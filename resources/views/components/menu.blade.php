@php
    use Illuminate\Support\Facades\Session;
    use App\Models\All_model;
    $all_model = new All_model();

    if(session()->get('userdata')['sans_bon'] == '1')// sans_bon
    {
        $lien_consultation = "consultation_clinique_numerique";
    }else
    {
        $lien_consultation = "consultation_clinique";
    }
@endphp

@php
    $style_menu = 'font-weight: bold; color: #204870; cursor: pointer;';
    $style_menu_entete_menu = 'font-weight: bold; color: #2f2f2f;';

    $infos_presta = $all_model->get_fullrow('presta','codpresta',session()->get('userdata')['user_codpresta']);
    $new_gestion = $infos_presta->new_gestion;
    $bon_numerique = $infos_presta->sans_bon;

    # SOLDE SOLUCOM
    $solde_data = $all_model->get_table_where('cmpt_sms_slde', 'id', 1);
    $solde_solucom = $solde_data[0]->sld;

    # SOLDE ORANGE
    $solde_orange = Session::get('solde_orange') ?? 0;
    $date_exp = Session::get('date_exp') ?? 0;
    Session::forget('solde_orange');
    Session::forget('date_exp');
@endphp
@php
    $menuProfileId = (int) (session()->get('userdata.user_profil') ?? 0);
    $menuProfileTheme = 'siege';
    if ($menuProfileId === 12) {
        $menuProfileTheme = 'pharmacie';
    } elseif ($menuProfileId === 13) {
        $menuProfileTheme = 'clinique';
    } elseif ($menuProfileId === 14) {
        $menuProfileTheme = 'chu';
    } elseif ($menuProfileId === 16) {
        $menuProfileTheme = 'optique';
    } elseif ($menuProfileId === 17) {
        $menuProfileTheme = 'dentaire';
    } elseif ($menuProfileId === 18) {
        $menuProfileTheme = 'site';
    }
@endphp
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>

        /* IcÃƒÂ´nes du menu modernisÃƒÂ©es */
    .menu-link i, .menu-link svg {
        font-size: 1.15em !important;
        color: #000080 !important;
        transition: color 0.18s;
        margin-right: 0.4em;
    }
    .menu-link.active i, .menu-link.active svg,
    .menu-link:hover i, .menu-link:hover svg,
    .menu-link:focus i, .menu-link:focus svg {
        color: #f43f5e !important;
    }
    /* Pour les badges d'action ou de notification dans le menu */
    .menu-link .menu-badge {
        background: linear-gradient(90deg, #6366f1 0%, #f43f5e 100%);
        color: #fff;
        font-size: 0.95em;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.25rem 0.8rem;
        margin-left: auto;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.10);
    }
    .menu-link {
        display: flex;
        align-items: center;


        color: #093461 !important;
        font-weight: 700;
        font-size: 0.9rem;
        letter-spacing: 0.01em;
        text-decoration: none;
        background: none;
        border: none;
        box-shadow: none;
        transition: none;
        box-sizing: border-box;
    }
    .menu-link.active, .menu-link:hover, .menu-link:focus {
        background: #f7fafd;
        color: #7c3aed !important;
        box-shadow: none;
        outline: none;
    }
    .menu-link .menu-badge {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.35rem 1rem;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.10);
        color: #fff;
        background: linear-gradient(90deg, #7c3aed 0%, #f43f5e 100%);

        padding: 0.7rem 1rem;
        border-radius: 14px;
        color: #204870 !important;
        font-weight: 500;
        font-size: 1rem;
        letter-spacing: 0.01em;
        text-decoration: none;
        background: linear-gradient(90deg, #7c3aed 0%, #f43f5e 100%);
        border: none;
        box-shadow: 0 1px 4px rgba(32, 72, 112, 0.03);
        transition: background 0.18s, color 0.18s, box-shadow 0.18s;
    }
    /* Menu soft, width rÃƒÂ©duite, hover doux */
    .layout-menu.menu-vertical.menu.bg-menu-theme {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 2px 10px rgba(32, 72, 112, 0.09);
        /* padding: 0.5rem 1.1rem 1.1rem 1.1rem;
        margin: 0.5rem auto 1rem auto; */
        padding: 0.6rem 0.8rem 1.2rem 0.5rem;
        max-width: 280px;
        min-width: 280px;
        font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        box-sizing: border-box;
        overflow: hidden;
    }
    .menu-item {
        margin-bottom: 0.3rem;

        box-shadow: 0 1px 4px rgba(32, 72, 112, 0.06);
        transition: box-shadow 0.18s, background 0.18s;
    }
     .menu-item.hover {

        background: linear-gradient(90deg, #e0e7ff 0%, #f7fafd 100%);
        border-radius: 10px;
        transition: box-shadow 0.18s, background 0.18s;
     }
    /* .menu-item:hover {
        border-left : 4px solid #000080;


    } */
    .solde-block {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fff;
        border-radius: 14px;
        box-shadow: none;
        margin-bottom: 0.7rem;
        padding: 0.5rem 0.9rem;
        border: 2px solid #f7fafd;
        transition: none;
        box-sizing: border-box;
        flex-wrap: wrap;
    }
    .solde-block:hover {
        box-shadow: none;
        transform: none;
    }
    .solde-label {
        font-weight: 700;
        color: #093461;
        font-size: 0.95rem;
        letter-spacing: 0.02em;
    }
    .solde-badge {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.88rem;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.3rem 0.8rem;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.10);
        color: #fff;
    }
    .solde-badge.mtarget { background: linear-gradient(90deg, #7c3aed 0%, #f43f5e 100%); }
    .solde-badge.solucom { background: linear-gradient(90deg, #6366f1 0%, #a200ff 100%); }
    .solde-badge.orange { background: linear-gradient(90deg, #f59e42 0%, #ff5700 100%); }
    .solde-badge.mondial { background: linear-gradient(90deg, #10b981 0%, #3b82f6 100%); }
    .solde-badge.blue { background: linear-gradient(90deg, #0ea5e9 0%, #6366f1 100%); }
    .solde-block {
        /* Ajout d'une bordure subtile inspirÃƒÂ©e du logo */
        border: 2px solid #ece7fa;
    }
    .solde-badge i { font-size: 1.1em; }


    /* Styles pour les services SMS inactifs */
    .solde-block.sms-inactive {
        opacity: 0.5;
        filter: grayscale(100%);
        pointer-events: none;
        cursor: not-allowed;
        background: #f0f0f0;
    }
    .solde-block.sms-active {
        border: 2px solid #28a745 !important;
        box-shadow: 0 0 12px rgba(40, 167, 69, 0.15) !important;
    }

    /* ...existing code... */
    .menu-link:hover, .menu-link:focus {
        background: #e3eaf5;
        color: #204870 !important;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.10);
        outline: none;
    }
    .app-brand.demo {
        background: #f7fafd;
        border-radius: 12px;
        box-shadow: 0 1px 4px rgba(32,72,112,0.07);
        margin-bottom: 0.8rem;
        padding: 0.3rem 0.3rem 0.15rem 0.3rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .app-brand-link img {
        width: 120px;
        height: 38px;
        border-radius: 8px;
    }
    @media (max-width: 600px) {
        .layout-menu.menu-vertical.menu.bg-menu-theme {
            max-width: 100vw;
            min-width: 0;
            padding: 0.4rem 0.1rem;
        }
        .app-brand-link img {
            width: 90px;
            height: 28px;
        }
    }

    /* Nouvelle navigation inspirÃ©e d'une interface d'administration moderne */
    #layout-menu.layout-menu {
        --menu-accent: #d71920;
        --menu-accent-soft: #fff1f1;
        --menu-hover: #fff7f7;
        --menu-border: #edf0f4;
        --menu-text: #182230;
        --menu-muted: #7d8797;
        width: 280px;
        max-width: 280px;
        min-width: 280px;
        height: 100vh;
        margin: 0;
        padding: 0 14px 18px;
        border: 0;
        border-right: 1px solid #edf0f4;
        border-radius: 0;
        background: #fff;
        box-shadow: 8px 0 28px rgba(33, 43, 54, 0.035);
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #dfe5ec transparent;
        font-family: 'Public Sans', 'Segoe UI', Arial, sans-serif;
    }

    #layout-menu.layout-menu.profile-theme-pharmacie {
        --menu-accent: #168455;
        --menu-accent-soft: #e9f7f0;
        --menu-hover: #f2faf5;
        --menu-border: #dcefe4;
    }

    #layout-menu.layout-menu.profile-theme-clinique {
        --menu-accent: #2563eb;
        --menu-accent-soft: #eff6ff;
        --menu-hover: #f5f8ff;
        --menu-border: #dfe9fb;
    }

    #layout-menu.layout-menu.profile-theme-chu {
        --menu-accent: #7c3aed;
        --menu-accent-soft: #f3edff;
        --menu-hover: #f8f5ff;
        --menu-border: #e9defb;
    }

    #layout-menu.layout-menu.profile-theme-optique {
        --menu-accent: #0891b2;
        --menu-accent-soft: #e6f8fc;
        --menu-hover: #f2fbfd;
        --menu-border: #d7eff4;
    }

    #layout-menu.layout-menu.profile-theme-dentaire {
        --menu-accent: #0f766e;
        --menu-accent-soft: #e6f6f4;
        --menu-hover: #f2faf9;
        --menu-border: #d7eeeb;
    }

    #layout-menu.layout-menu.profile-theme-site {
        --menu-accent: #475569;
        --menu-accent-soft: #f1f5f9;
        --menu-hover: #f7f9fb;
        --menu-border: #e5eaf0;
    }

    #layout-menu.layout-menu::-webkit-scrollbar { width: 5px; }
    #layout-menu.layout-menu::-webkit-scrollbar-thumb { background: #dfe5ec; border-radius: 10px; }

    #layout-menu .app-brand.demo {
        position: sticky;
        top: 0;
        z-index: 20;
        min-height: 82px;
        margin: 0 -14px 10px;
        padding: 18px 18px 14px 24px;
        border: 0;
        border-bottom: 1px solid var(--menu-border);
        border-radius: 0;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: none;
        flex-direction: row;
        justify-content: space-between;
        backdrop-filter: blur(10px);
    }

    #layout-menu .app-brand-link { margin: 0 !important; }
    #layout-menu .app-brand-link img {
        width: auto;
        max-width: 150px;
        height: 42px;
        margin: 0 !important;
        border-radius: 0;
        box-shadow: none;
        object-fit: contain;
    }

    #layout-menu .espace-pharmacie-banner,
    #layout-menu .layout-menu-toggle {
        display: none !important;
    }

    #layout-menu .menu-search-bar {
        width: auto !important;
        height: 44px;
        margin: 4px 2px 12px !important;
        padding: 0 13px !important;
        border: 1px solid #edf0f4 !important;
        border-radius: 9px !important;
        background: #f8fafc !important;
    }

    #layout-menu .menu-search-bar:focus-within {
        border-color: #b8d4ff !important;
        background: #fff !important;
        box-shadow: 0 0 0 3px rgba(22, 119, 255, 0.08);
    }

    #layout-menu #menuSearchInput {
        height: 42px;
        padding: 0 4px !important;
        color: #27364b !important;
        font-size: 0.88rem !important;
    }

    #layout-menu #menuSearchInput::placeholder { color: #9aa4b2; }

    #layout-menu .menu-inner {
        padding: 4px 0 0 !important;
    }

    #layout-menu .menu-inner > br { display: none; }

    #layout-menu .menu-item,
    #layout-menu .menu-header {
        margin: 2px 0 !important;
        border: 0;
        box-shadow: none;
    }

    #layout-menu .menu-header {
        height: auto;
        margin: 18px 10px 6px !important;
        padding: 0;
    }

    #layout-menu .menu-header-text {
        color: #a0a8b3 !important;
        font-size: 0.69rem;
        font-weight: 700 !important;
        letter-spacing: 0.09em;
    }

    #layout-menu .menu-link {
        min-height: 44px;
        margin: 0 2px;
        padding: 8px 12px !important;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #364152 !important;
        box-shadow: none !important;
        font-size: 0.875rem !important;
        font-weight: 550 !important;
        line-height: 1.25;
        white-space: normal;
        overflow-wrap: anywhere;
        transition: background 0.16s ease, color 0.16s ease, transform 0.16s ease;
    }

    #layout-menu .menu-link > span:not(.menu-badge) {
        flex: 1 1 auto;
        min-width: 0;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    #layout-menu .menu-link:hover,
    #layout-menu .menu-link:focus,
    #layout-menu .menu-item.open > .menu-link {
        background: var(--menu-hover);
        color: var(--menu-accent) !important;
        transform: translateX(2px);
    }

    #layout-menu .menu-link.active,
    #layout-menu .menu-item.active > .menu-link {
        background: var(--menu-accent-soft);
        color: var(--menu-accent) !important;
        font-weight: 700 !important;
        box-shadow: none !important;
    }

    #layout-menu .menu-link i,
    #layout-menu .menu-link svg {
        width: 22px;
        margin-right: 11px !important;
        color: #6f7a8a !important;
        font-size: 1.05rem !important;
        text-align: center;
        transition: color 0.16s ease;
    }

    #layout-menu .menu-item.active > .menu-link i,
    #layout-menu .menu-item.active > .menu-link svg,
    #layout-menu .menu-link.active i,
    #layout-menu .menu-link.active svg,
    #layout-menu .menu-link:hover i,
    #layout-menu .menu-link:focus i,
    #layout-menu .menu-item.open > .menu-link i {
        color: var(--menu-accent) !important;
    }

    #layout-menu .menu-sub {
        margin: 2px 0 4px 20px;
        padding: 0 0 0 10px;
        border-left: 1px solid var(--menu-border);
    }

    #layout-menu .menu-sub .menu-link {
        min-height: 38px;
        padding: 7px 9px !important;
        font-size: 0.82rem !important;
    }

    #layout-menu .menu-sub .menu-link i { width: 18px; margin-right: 8px !important; }

    #layout-menu .menu-toggle::after {
        color: #9aa4b2;
        font-size: 0.72rem;
    }

    #layout-menu .menu-badge,
    #layout-menu .solde-badge {
        height: 24px;
        min-width: 24px;
        margin-left: auto;
        padding: 0 8px;
        border-radius: 999px;
        background: var(--menu-accent-soft);
        box-shadow: none;
        color: var(--menu-accent);
        font-size: 0.72rem;
        font-weight: 700;
        justify-content: center;
    }

    #layout-menu .solde-block {
        height: 42px;
        margin: 3px 2px !important;
        padding: 7px 10px 7px 12px !important;
        border: 1px solid #edf0f4 !important;
        border-radius: 8px !important;
        background: #fff !important;
        box-shadow: none !important;
    }

    #layout-menu .solde-label {
        color: #364152;
        font-size: 0.78rem;
    }

    #layout-menu .solde-badge.mtarget,
    #layout-menu .solde-badge.solucom,
    #layout-menu .solde-badge.orange,
    #layout-menu .solde-badge.mondial,
    #layout-menu .solde-badge.blue {
        background: var(--menu-accent-soft);
        color: var(--menu-accent);
    }

    #layout-menu .menu-item.mb-4 {
        margin-bottom: 5px !important;
    }

    #layout-menu [style*="box-shadow"] { box-shadow: none !important; }

    @media (max-width: 1199px) {
        #layout-menu.layout-menu {
            width: 320px;
            max-width: 320px;
            min-width: 320px;
        }
    }

    @media (max-width: 600px) {
        #layout-menu.layout-menu {
            width: min(88vw, 320px);
            max-width: 320px;
            min-width: 0;
            padding-inline: 12px;
        }
    }

    .layout-horizontal .layout-page {
        flex-direction: column;
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .layout-horizontal .content-wrapper {
        flex-basis: auto;
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    @media (min-width: 1200px) {
        #layout-menu.layout-menu.menu-horizontal {
            position: sticky;
            top: 84px;
            z-index: 1030;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            flex: 0 0 60px;
            height: 60px;
            min-height: 60px;
            margin: 0;
            padding: 0 32px 0 16px;
            overflow: visible;
            border-right: 0;
            border-bottom: 1px solid #edf0f4;
            box-shadow: 0 5px 16px rgba(33, 43, 54, 0.035);
        }

        #layout-menu.menu-horizontal .menu-inner-shadow {
            display: none !important;
        }

        #layout-menu.menu-horizontal .app-brand.demo {
            position: static;
            flex: 0 0 auto;
            min-height: 58px;
            margin: 0 12px 0 0;
            padding: 8px 14px 8px 0 !important;
            border-right: 1px solid #edf0f4;
            border-bottom: 0;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            flex-direction: row !important;
        }

        #layout-menu.menu-horizontal .app-brand-link img {
            max-width: 120px;
            height: 38px;
            margin: 0 !important;
        }

        #layout-menu.menu-horizontal .menu-inner {
            min-width: 0;
            align-items: center;
            gap: 0;
            padding: 0 !important;
        }

        #layout-menu.menu-horizontal > .menu-layout-container {
            display: flex;
            align-items: center;
            width: 100%;
            min-width: 0;
        }

        #layout-menu.menu-horizontal .menu-inner > .menu-item {
            flex: 0 0 auto;
            margin: 0 !important;
            /* Espacement en padding et non en gap : le défilement du menu (menu.js)
               ne compte que la largeur des éléments, un gap couperait le dernier lien. */
            padding-right: 3px;
        }

        #layout-menu.menu-horizontal .menu-inner > .menu-item:last-child {
            padding-right: 32px;
        }

        #layout-menu.menu-horizontal .menu-link,
        #layout-menu.menu-horizontal .menu-link > span:not(.menu-badge) {
            white-space: nowrap;
        }

        #layout-menu.menu-horizontal .menu-sub {
            margin: 0;
            padding: 0.375rem 0;
            border: 0;
        }
    }

    @media (max-width: 600px) {
        #layout-menu.menu-horizontal {
            top: 60px;
        }
    }
</style>

<button type="button" title="Aller vers le haut" aria-label="Retour en haut" class="scroll-to-top" onclick="scrollToTop()">
    <i class="bi bi-arrow-up" aria-hidden="true"></i>
</button>

    <aside id="layout-menu" class="layout-menu menu-horizontal menu bg-menu-theme profile-theme-{{ $menuProfileTheme }}">
        <div class="menu-layout-container">
        <!-- Barre de recherche du menu -->
        {{-- <div class="menu-search-bar" style="width:100%;margin-bottom:10px;display:flex;align-items:center;background:#f7fafd;border-radius:10px;padding:0.3em 0.8em;border:1px solid #e0e7ff;">
            <i class="bi bi-search" style="color:#7c3aed;font-size:1.2em;margin-right:0.5em;"></i>
            <input type="text" id="menuSearchInput" placeholder="Rechercher dans le menu..." onkeyup="filtrerMenu()" autocomplete="off" style="border:none;background:transparent;outline:none;width:100%;font-size:1em;color:#204870;padding:0.4em 0.2em;" />
        </div> --}}
        <script>
        function filtrerMenu() {
            var input = document.getElementById('menuSearchInput');
            var filter = input.value.toLowerCase();
            var menu = document.querySelector('.menu-inner');
            if (!menu) return;
            var items = menu.querySelectorAll('.menu-item, .menu-header');
            items.forEach(function(item) {
                var text = item.textContent || item.innerText;
                if (filter === "") {
                    item.style.display = '';
                } else {
                    if (text.toLowerCase().indexOf(filter) > -1) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
        }
        </script>
        <div class="app-brand demo" style="box-shadow: 0 4px 16px rgba(32,72,112,0.13); border-radius: 14px; background: #fff; display: flex; flex-direction: column; align-items: center; padding-bottom: 0.7em;">
            <a class="app-brand-link" style="margin-bottom: 0.2em;">
                <img style="width: 120px; height: 38px; border-radius: 8px; margin-top: 0.5em; margin-bottom: 0.3em; box-shadow: 0 2px 8px rgba(32,72,112,0.10);" src="{{ asset('logope.png') }}">
            </a>
            <div class="espace-pharmacie-banner">
                <i class="bi bi-capsule-pill" style="font-size: 1.3em; margin-right: 0.5em;"></i>
                ESPACE PHARMACIE
            </div>
            <a id="ferme_menu_mobile" style="{{$style_menu}}" class="layout-menu-toggle menu-link text-large ms-auto">
                <i class="bi bi-list d-none d-xl-block menu-icon align-middle"></i>
                <i class="bi bi-x-lg d-block d-xl-none menu-icon align-middle"></i>
            </a>
        </div>
        <style>
            .espace-pharmacie-banner {
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(90deg, #0ea5e9 0%, #2563eb 100%);
                color: #fff;
                font-weight: 800;
                font-size: 1.15em;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(32,72,112,0.10);
                padding: 0.5em 1.2em;
                margin-top: 0.5em;
                margin-bottom: 0.2em;
                letter-spacing: 0.5px;
                transition: background 0.2s, box-shadow 0.2s;


            }
            .espace-pharmacie-banner:hover {
                background: linear-gradient(90deg, #2563eb 0%, #0ea5e9 100%);
                box-shadow: 0 4px 16px rgba(32,72,112,0.13);
            }
        </style>
        <div class="menu-inner-shadow"></div>
        <ul class="menu-inner py-1">
                        {{-- <//?php
                // RÃ©cupÃ©rer l'ID du distributeur SMS actuellement actif
                $active_sms_id = \DB::table('service_envoi_sms')->value('idcompte') ?? null;

                // RÃ©cupÃ©rer les IDs des services SMS
                $mondial_id = \DB::table('compte_sms')->where('libelle', 'like', '%MONDIAL%')->value('id');
                $mtarget_id = \DB::table('compte_sms')->where('libelle', 'like', '%MTARGET%')->value('id');
                $orange_id = \DB::table('compte_sms')->where('libelle', 'like', '%ORANGE%')->value('id');

                // DÃ©terminer si chaque service est actif
                $mondial_active = ($mondial_id && $active_sms_id == $mondial_id) ? true : false;
                $mtarget_active = ($mtarget_id && $active_sms_id == $mtarget_id) ? true : false;
                $orange_active = ($orange_id && $active_sms_id == $orange_id) ? true : false;
            ?> --}}
            {{-- @if(session()->get('userdata')['user_profil'] < 10)
                <li class="menu-item mb-2">
                    <div class="solde-block {{ $mondial_active ? 'sms-active' : 'sms-inactive' }}" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Solde du compte MONDIAL {{ $mondial_active ? '(SERVICE ACTIF)' : '' }}">
                        <span class="solde-label">MONDIAL {{ $mondial_active ? 'âœ“' : '' }}</span>
                        <span class="solde-badge mondial">
                            <//?php echo solde_mondial_sms() ?? 0;?><i class="bi bi-chat-square-dots-fill menu-icon"></i>
                        </span>
                    </div>
                    <div class="solde-block {{ $mtarget_active ? 'sms-active' : 'sms-inactive' }}" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Solde du compte MTARGET {{ $mtarget_active ? '(SERVICE ACTIF)' : '' }}">
                        <span class="solde-label">MTARGET {{ $mtarget_active ? 'âœ“' : '' }}</span>
                        <span class="solde-badge mtarget">
                            </?php echo number_format((int)solde_m_target(), 0, ',', '.') ?? 0;?> <i class="bi bi-chat-square-dots-fill menu-icon"></i>
                        </span>
                    </div>

                    <div class="solde-block {{ $orange_active ? 'sms-active' : 'sms-inactive' }}" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Solde du compte ORANGE CI {{ $orange_active ? '(SERVICE ACTIF)' : '' }}">
                        <span class="solde-label">ORANGE CI {{ $orange_active ? 'âœ“' : '' }}</span>
                        <span class="solde-badge orange">
                            </?=number_format((int)$solde_orange, 0, ',', '.');?> <i class="bi bi-chat-square-dots-fill menu-icon"></i>
                        </span>
                        <span class="solde-badge orange mt-2">
                            EXP le </?=date('d/m/Y', strtotime($date_exp))?>
                        </span>
                    </div>
                </li>
            @endif --}}

            <li class="menu-item mb-4">
                @if((session()->get('userdata')['user_profil'] == '13') || (session()->get('userdata')['user_profil'] == '14') || (session()->get('userdata')['user_profil'] == '7'))
                <?php

                    if($new_gestion == 1){
                        $gestion_par_service = $infos_presta->gestion_par_service;

                        $codeservice = 3;

                        $date_new_gestion = $infos_presta->date_new_gestion;

                        $retour_new_gestion_bon = bonChronologiqueDisponible($gestion_par_service,$codeservice,$date_new_gestion);

                        $resteStock = $retour_new_gestion_bon['resteStock'];
                    }else{
                        $resteStock = '0';
                    }
                ?>
                    @if($new_gestion == 1)
                        @if($bon_numerique == 0)
                            <a style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); border-bottom: 3px solid #cb2b61; border-top: 1px solid #cb2b61; border-left: 1px solid #cb2b61; border-right: 3px solid #cb2b61; border-radius:5px" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Nombre de bons en stock : <?=number_format((int)$resteStock, 0, ',', '.');?>">
                                <div style="font-weight: bold; color: #093461; font-weight: bold;">EN STOCK</div>
                                <div class="badge bg-instagram rounded-pill ms-auto" style="font-size: 11.5pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                    <?=number_format((int)$resteStock, 0, ',', '.');?> <i class="bi bi-file-earmark-fill"></i>
                                </div>
                            </a>
                        @endif
                    @endif
                @endif
            </li>
            <!-- Dashboards -->
            {{-- @if(session()->get('userdata')['user_profil'] < '10')
            <li class="menu-item mb-4">
                <a style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); border-bottom: 3px solid #5bccf6; border-top: 1px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 3px solid #5bccf6; border-radius:5px" target="_blank" href="{{('')}}" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Lancer l'application dans un nouvel onglet">
                    <i class="bi bi-box-arrow-up-right menu-icon"></i>
                    <div style="font-weight: bold;" data-i18n="Ouvrir dans une autre vue">Ouvrir dans une autre vue</div>
                    <div class="badge bg-primary rounded-pill ms-auto">
                        <i class="bi bi-box-arrow-up-right"></i>
                    </div>
                </a>
            </li>
            @endif --}}
            <li id="menu_accueil" class="menu-item active">
                <a href="{{ url('/') }}" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Revenir au tableau de bord principal">
                    <i class="bi bi-grid-fill menu-icon"></i>
                    <div data-i18n="Tableau de bord principal">Tableau de bord principal</div>
                </a>
            </li>
            @if(session()->get('userdata')['user_profil'] == '7')
            <li id="menu_souscriptions_familles" class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bi bi-people-fill"></i>
                <div data-i18n="Souscriptions et familles">Souscriptions et familles</div>
                </a>
                <ul class="menu-sub">
                            <li id="menu_procedure_souscription" class="menu-item">
                                <a onclick="appelle_page('procedure_souscription', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Créer un nouveau client, créer une police, créer un produit, faire des incorporations familiales">
                                    <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                                    <div data-i18n="Procédure souscription">Procédure souscription</div>
                                </a>
                            </li>
                            <li id="menu_gestion_familles" class="menu-item">

                                <a onclick="appelle_page('gestion_familles', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des familles">
                                    <i class="menu-icon bi bi-folder"></i>
                                    <div data-i18n="Gérer les dossiers famille">Gérer les dossiers famille</div>
                                </a>
                            </li>
                </ul>
            </li>
            @endif
            {{-- @if(session()->get('userdata')['user_profil'] == '7')
            @php
                $nbFichiersMedecins = \Illuminate\Support\Facades\DB::table('medecins_fichiers')->count();
            @endphp
            <li id="menu_prestataires" class="menu-item">
                <a onclick="ouvrir_modal_prestataires()" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Liste des prestataires">
                    <i class="bi bi-building-check menu-icon"></i>
                    <div data-i18n="Partenaires soins">Partenaires soins</div>
                </a>
            </li>
            <li id="menu_medecins_fichiers" class="menu-item">
                <a onclick="ouvrir_modal_medecins_fichiers()" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="TÃ©lÃ©charger les fichiers CSV des mÃ©decins">
                    <i class="bi bi-person-vcard-fill menu-icon"></i>
                    <div data-i18n="RÃ©pertoire mÃ©dical">RÃ©pertoire mÃ©dical</div>
                    <span class="menu-badge">{{ $nbFichiersMedecins }}</span>
                </a>
            </li>
            @endif --}}
            {{-- @if(session()->get('userdata')['user_profil'] != '12')
            <li id="menu_pharmacies_gardes" class="menu-item">
                <a onclick="ouvrir_modal_pharmacies_gardes()" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir les pharmacies de garde">
                    <i class="bi bi-shop-window menu-icon"></i>
                    <div data-i18n="Pharmacies disponibles">Pharmacies disponibles</div>
                </a>
            </li>
            <li id="menu_pharmacies_gardes_conventionnees" class="menu-item">
                <a onclick="ouvrir_modal_pharmacies_gardes_conventionnees()" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir uniquement les pharmacies de garde conventionnees">
                    <i class="bi bi-shield-check menu-icon"></i>
                    <div data-i18n="Pharmacies partenaires disponibles">Pharmacies partenaires disponibles</div>
                </a>
            </li>
             @endif --}}
            @if(session()->get('userdata')['user_profil'] == '12')
            @php
            $hideServirBon = false;
            $hideRattraperBon = false;
            $userCodpresta = session()->get('userdata')['user_codpresta'] ?? null;
            if (!empty($userCodpresta)) {
                $plafond = \Illuminate\Support\Facades\DB::table('plafond_pharmacies')
                    ->where('code_pharmacie', $userCodpresta)
                    ->value('plafond');
                if (!is_null($plafond)) {
                    $sumPartsogemad = \Illuminate\Support\Facades\DB::table('medicservis')
                        ->where('codpresta', $userCodpresta)
                        ->whereRaw('MONTH(Dateservi) = MONTH(CURDATE())')
                        ->whereRaw('YEAR(Dateservi) = YEAR(CURDATE())')
                        ->sum('partsogemad');
                    $hideServirBon = ($sumPartsogemad > $plafond);
                    $hideRattraperBon = ($sumPartsogemad > $plafond);
                }
            }
            @endphp
            <!-- MENU PHARMACIE -->
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">ESPACE PHARMACIE</span>
            </li>
            @unless($hideServirBon)
            <li id="menu_servir_bon" class="menu-item">
                <a onclick="appelle_page('servir_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Servir un bon">
                    <i class="bi bi-bag-check-fill menu-icon"></i>
                    <div data-i18n="Délivrer une prise en charge">Délivrer une prise en charge</div>
                </a>
            </li>
            @endunless
            @endif

            @if((session()->get('userdata')['user_profil'] == '13')||(session()->get('userdata')['user_profil'] == '14'))
            <!-- MENU CLINIQUE -->
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">ESPACE SOINS</span>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-heart-pulse-fill"></i>
                    <div data-i18n="Demandes de soins">Demandes de soins</div>
                </a>
                <ul class="menu-sub">
            @if(session()->get('userdata')['agent_sogemad_connecte'] == 'non')
                @if($bon_numerique == 0)
                <li id="menu_consultation_clinique" class="menu-item">
                    <a onclick="appelle_page('consultation_clinique', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Editer un bon de consultation">
                        <i class="bi bi-clipboard2-pulse-fill menu-icon"></i>
                        <div data-i18n="Demande de consultation">Demande de consultation</div>
                    </a>
                </li>
                @endif
                @if($bon_numerique == 1)
                <li id="menu_consultation_clinique_numerique" class="menu-item">
                    <a onclick="appelle_page('consultation_clinique_numerique', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Editer un bon de consultation">
                        <i class="menu-icon bi bi-clipboard2-pulse-fill"></i>
                        <div data-i18n="Demande de consultation">Demande de consultation</div>
                    </a>
                </li>
                @endif
            @endif
            <li id="menu_hospit_maternite" class="menu-item">
                <a onclick="appelle_page('hospit_maternite', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Soumettre une demande d'hospitalisation, maternité, soins infirmiers, chirurgie, rééducation et de mise en observation.">
                    <i class="bi bi-hospital-fill menu-icon"></i>
                    <div data-i18n="Soins et séjour">Soins et séjour</div>
                </a>
            </li>
            <li id="menu_analyse_radio" class="menu-item">
                <a onclick="appelle_page('analyse_radio', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Soumettre une demande d'analyse et de radio.">
                    <i class="ti ti-microscope"></i>
                    <div data-i18n="Examens médicaux">Examens médicaux</div>
                </a>
            </li>
            <li id="menu_soins_dentaire" class="menu-item">
                <a onclick="appelle_page('soins_dentaire', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Soumettre une demande de soins dentaires">
                    <i class="menu-icon bi bi-emoji-smile-fill"></i>
                    <div data-i18n="Traitements bucco-dentaires">Traitements bucco-dentaires</div>
                </a>
            </li>
                </ul>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-clipboard2-check-fill"></i>
                    <div data-i18n="Suivi des prises en charge">Suivi des prises en charge</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_code_affection" class="menu-item">
                <a onclick="appelle_page('code_affection', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Renseigner les codes d'affection d'un bon">
                    <i class="menu-icon bi bi-clipboard2-check-fill"></i>
                    <div data-i18n="Diagnostic et ordonnance">Diagnostic et ordonnance</div>
                </a>
            </li>
            {{-- <li id="menu_ajouter_medecin" class="menu-item">
                <a onclick="ouvrir_modal_medecins()" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="TÃ©lÃ©verser un fichier CSV de mÃ©decins">
                    <i class="bi bi-person-plus-fill menu-icon"></i>
                    <div data-i18n="Ajouter un mÃ©decin">Ajouter un médecin</div>
                </a>
            </li> --}}
            <li id="menu_imprimer_bon" class="menu-item">
                <a onclick="appelle_page('imprimer_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Imprimer un bon déjà enregistré">
                    <i class="bi bi-printer-fill menu-icon"></i>
                    <div data-i18n="Editer la prise en charge">Editer la prise en charge</div>
                </a>
            </li>
            {{-- <li id="menu_annuler_bon" class="menu-item">
                <a onclick="appelle_page('annuler_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Annuler un bon déjà enregistré">
                    <i class="menu-icon bi bi-x-octagon-fill"></i>
                    <div data-i18n="Annuler la prise en charge">Annuler la prise en charge</div>
                </a>
            </li> --}}
            <li id="menu_visualisation" class="menu-item">
                <a onclick="appelle_page('visualisation', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Vérifier l'état d'une prise en charge / Imprimer une prise en charge">
                    <i class="bi bi-search-heart-fill menu-icon"></i>
                    <div data-i18n="Consulter l'état">Consulter l'état</div>
                </a>
            </li>
                </ul>
            </li>
            @endif

            @if(session()->get('userdata')['user_profil'] == '16')
            <!-- MENU CABINETS D'OPTIQUE -->
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">ESPACE SOINS</span>
            </li>
            <li id="menu_visualisation" class="menu-item">
                <a onclick="appelle_page('visualisation', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="VÃƒÂ©rifier l'Ã©tat d'une prise en charge / Imprimer une prise en charge">
                    <i class="menu-icon tf-icons bi-search-heart-fill"></i>
                    <div data-i18n="Consulter l'état">Consulter l'état</div>
                </a>
            </li>
            @endif

            @if(session()->get('userdata')['user_profil'] == '17')
            <!-- MENU CABINETS DENTAIRES -->
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">ESPACE SOINS</span>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-emoji-smile-fill"></i>
                    <div data-i18n="Soins bucco-dentaires">Soins bucco-dentaires</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_consultation_clinique" class="menu-item">
                <a onclick="appelle_page('{{$lien_consultation}}')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Editer un bon de consultation">
                    <i class="menu-icon bi bi-person-vcard-fill"></i>
                    <div data-i18n="Demande soins bucco-dentaire">Demande soins bucco-dentaire</div>
                </a>
            </li>
            <li id="menu_soins_dentaire" class="menu-item">
                <a onclick="appelle_page('soins_dentaire', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Soumettre une demande de soins dentaires">
                    <i class="menu-icon bi bi-clipboard2-check-fill"></i>
                    <div data-i18n="Traitements bucco-dentaires">Traitements bucco-dentaires</div>
                </a>
            </li>
            <li id="menu_code_affection" class="menu-item">
                <a onclick="appelle_page('code_affection', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Renseigner les codes d'affection d'un bon">
                    <i class="menu-icon bi bi-clipboard2-check-fill"></i>
                    <div data-i18n="Diagnostic et ordonnance">Diagnostic et ordonnance</div>
                </a>
            </li>
            <li id="menu_imprimer_bon" class="menu-item">
                <a onclick="appelle_page('imprimer_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Imprimer un bon dÃ©jÃ  enregistrÃ©">
                    <i class="menu-icon bi bi-printer-fill"></i>
                    <div data-i18n="Éditer la prise en charge">Éditer la prise en charge</div>
                </a>
            </li>
            {{-- <li id="menu_annuler_bon" class="menu-item">
                <a onclick="appelle_page('annuler_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Annuler un bon dÃ©jÃ  enregistrÃ©">
                    <i class="menu-icon bi bi-x-octagon-fill"></i>
                    <div data-i18n="Annuler la prise en charge">Annuler la prise en charge</div>
                </a>
            </li> --}}
            <li id="menu_visualisation" class="menu-item">
                <a onclick="appelle_page('visualisation', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="VÃ©rifier l'Ã©at d'une prise en charge / Imprimer une prise en charge">
                    <i class="menu-icon tf-icons bi-search-heart-fill"></i>
                    <div data-i18n="Consulter l'état">Consulter l'état</div>
                </a>
            </li>
                </ul>
            </li>
            @endif

            @if(session()->get('userdata')['user_profil'] == '18')
            <!-- MENU SITE DE DISTRIBUTION -->
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">ESPACE DISTRIBUTION</span>
            </li>
            {{-- <li id="menu_distribution_bons" class="menu-item">
                <a onclick="appelle_page('distribution_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Distribution des bons">
                    <i class="bi bi-box-seam-fill menu-icon"></i>
                    <div data-i18n="Répartition des supports">Répartition des supports</div>
                </a>
            </li> --}}
            @endif

            <!-- VALIDATION DES PRISES EN CHARGE -->
            @if((session()->get('userdata')['user_profil'] == '1')||(session()->get('userdata')['user_profil'] == '3')||(session()->get('userdata')['user_profil'] == '7')||(session()->get('userdata')['user_profil'] == '10'))
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">CENTRE D'ACTIVITES</span>
            </li>
            <li id="menu_gestion_prises_en_charge" class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-clipboard2-pulse-fill"></i>
                    <div data-i18n="Gestion des prises en charge">Gestion des prises en charge</div>
                </a>
                <ul class="menu-sub">
                    @if($bon_numerique == 0)
                    <li id="menu_consultation_clinique" class="menu-item">
                        <a onclick="appelle_page('consultation_clinique', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Editer un bon de consultation">
                            <i class="menu-icon bi bi-person-fill"></i>
                            <div data-i18n="Demande de consultation">Demande de consultation</div>
                        </a>
                    </li>
                    @else
                    <li id="menu_consultation_clinique_numerique" class="menu-item">
                        <a onclick="appelle_page('consultation_clinique_numerique', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Editer un bon de consultation">
                            <i class="menu-icon bi bi-person-fill"></i>
                            <div data-i18n="Demande de consultation">Demande de consultation</div>
                        </a>
                    </li>
                    @endif
                    <li id="menu_code_affection" class="menu-item">
                        <a onclick="appelle_page('code_affection', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Renseigner les codes d'affection d'un bon">
                            <i class="menu-icon bi bi-clipboard2-check-fill"></i>
                            <div data-i18n="Diagnostic et ordonnance">Diagnostic et ordonnance</div>
                        </a>
                    </li>
                    <li id="menu_imprimer_bon" class="menu-item">
                        <a onclick="appelle_page('imprimer_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Imprimer un bon dÃ©jÃ  enregistrÃ©">
                            <i class="menu-icon bi bi-printer-fill"></i>
                            <div data-i18n="Éditer la prise en charge">Éditer la prise en charge</div>
                        </a>
                    </li>
                    {{-- <li id="menu_annuler_bon" class="menu-item">
                        <a onclick="appelle_page('annuler_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Annuler un bon dÃ©jÃ  enregistrÃ©">
                            <i class="menu-icon bi bi-x-octagon-fill"></i>
                            <div data-i18n="Annuler la prise en charge">Annuler la prise en charge</div>
                        </a>
                    </li> --}}
                </ul>
            </li>
            <li id="menu_suivi_controles" class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-search-heart-fill"></i>
                    <div data-i18n="Suivi et contrôles">Suivi et contrôles</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_traiter_demandes" class="menu-item">
                <a onclick="appelle_page('traiter_demandes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Traiter les demandes de prise en charge en attente">
                    <i class="menu-icon bi bi-inboxes-fill"></i>
                    <div data-i18n="Examiner les requêtes">Examiner les requêtes</div>
                </a>
            </li>
            {{-- <li id="menu_hospit_maternite_bureau_direct" class="menu-item">
                <a onclick="appelle_page('hospit_maternite_bureau_direct', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Valider une demande d'hospitalisation, maternité, soins dentaires, chirurgie, rééducation, mise en observation, soins infirmiers en bureau direct">
                    <i class="menu-icon tf-icons bi-heart-pulse-fill"></i>
                    <div data-i18n="Validation soins directe">Validation soins directe</div>
                </a>
            </li> --}}
            {{-- <li id="menu_analyse_radio_bureau_direct" class="menu-item">
                <a onclick="appelle_page('analyse_radio_bureau_direct', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Valider une demande d'analyse ou radio en bureau direct">
                    <i class="menu-icon tf-icons bi-clipboard2-pulse-fill"></i>
                    <div data-i18n="Validation examens directe">Validation examens directe</div>
                </a>
            </li> --}}
            <li id="menu_visualisation" class="menu-item">
                <a onclick="appelle_page('visualisation', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Vérifier l'État d'une prise en charge / Imprimer une prise en charge">
                    <i class="menu-icon tf-icons bi-search-heart-fill"></i>
                    <div data-i18n="Consulter l'état">Consulter l'état</div>
                </a>
            </li>
            {{-- <li id="menu_information_bon" class="menu-item">
                <a onclick="ouvrir_modal_information_bon()" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir les informations d'un bon">
                    <i class="menu-icon tf-icons bi-info-circle-fill"></i>
                    <div data-i18n="Détails de la prise en charge">Détails de la prise en charge</div>
                </a>
            </li> --}}
            {{-- <li id="menu_reception_factures_box" class="menu-item">
                <a onclick="appelle_page('reception_factures_box', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir les numéros de règlement prestataire d'une période de consommation">
                    <i class="bi bi-upc-scan menu-icon"></i>
                    <div data-i18n="Contrôle des factures box">Contrôle des factures box</div>
                </a>
            </li> --}}
            <li id="menu_verifier_prescription" class="menu-item">
                <a onclick="appelle_page('verifier_prescription', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Vérifier les médicaments prescrits sur un bon de pharmacie">
                    <i class="menu-icon bi bi-capsule-pill"></i>
                    <div data-i18n="Contrôler une ordonnance">Contrôler une ordonnance</div>
                </a>
            </li>
                </ul>
            </li>
            {{-- <li id="menu_gestion_electronique" class="menu-item">
                        <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon bi bi-cloud-arrow-up-fill"></i>
                            <div data-i18n="Gestion Ã©lectronique">Gestion Ã©lectronique</div>
                        </a>
                        <ul class="menu-sub">
                            <li id="menu_gestion_electronique_familles" class="menu-item">
                                <a onclick="appelle_page('gestion_electronique_familles', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Ouvrir la page de gestion Ã©lectronique des familles">
                                    <div data-i18n="Dossiers famille">Dossiers famille</div>
                                </a>
                            </li>
                        </ul>
                    </li> --}}

            @if((session()->get('userdata')['user_profil'] == '7' && session()->get('userdata')['agent_sogemad_connecte'] == 'non') || (session()->get('userdata')['user_profil'] == '1') || (session()->get('userdata')['user_profil'] == '3') || (session()->get('userdata')['user_profil'] == '10'))
            {{-- <li id="menu_connexion_prestataire" class="menu-item">
                <a onclick="appelle_page('connexion_prestataire', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Se connecter en tant qu'un prestataire">
                    <i class="bi bi-building-fill menu-icon"></i>
                    <div data-i18n="Accès partenaire">Accès partenaire</div>
                </a>
            </li> --}}

            <!--<li id="menu_etat_cartes_adherents" class="menu-item">-->
            <!--    <a onclick="appelle_page('edition_cartes_moderne')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Cartes modernes">-->
            <!--        <i class="menu-icon bi bi-credit-card-fill"></i>-->
            <!--        <div data-i18n="Nouveau support assurance">Nouveau support assurance</div>-->
            <!--    </a>-->
            <!--</li> -->
            <!--<li id="menu_php_my_admin" class="menu-item">-->
            <!--    <a onclick="appelle_page('php_my_admin', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher une valeur dans la base de donnÃƒÂ©es">-->
            <!--        <i class="bi bi-database-fill-gear menu-icon"></i>-->
            <!--        <div data-i18n="Console données">Console données</div>-->
            <!--    </a>-->
            <!--</li>-->
            {{-- <li id="menu_verifier_prescription" class="menu-item">
                <a target="_blank" href="{{('maj_cofos')}}" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Mise Ã  jour COFOS, ADP,...">
                    <i class="menu-icon bi bi-link-45deg"></i>
                    <div data-i18n="Synchroniser les référentiels">Synchroniser les référentiels</div>
                </a>
            </li> --}}
            {{-- <li id="menu_user_validation_sinistre" class="menu-item">
                <a onclick="appelle_page('user_validation_sinistre', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir les validations effectuÃ©es par les agents du sinistre">
                    <i class="bi bi-check-circle-fill menu-icon"></i>
                    <div data-i18n="Historique des validations">Historique des validations</div>
                </a>
            </li> --}}
            @endif

            <!-- SIEGE (ACCUEIL) -->
            
            {{-- Factures et remboursement : le profil 1 les retrouve dans les menus Pôle contentieux et Pôle finances --}}
            @if(session()->get('userdata')['user_profil'] == '7' || (session()->get('userdata')['user_profil'] == '3'))
            <li id="menu_facturation" class="menu-item">
                <a onclick="appelle_page('reception_factures_systeme', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Réception, contrôle, règlement et quittance des factures des prestataires">
                    <i class="menu-icon bi bi-receipt"></i>
                    <div data-i18n="Factures prestataires">Factures prestataires</div>
                </a>
            </li>
            {{-- Pages ouvertes depuis la barre latérale de « Factures prestataires » : entrées masquées, gardées pour que le menu reste actif sur chaque onglet --}}
            <li id="menu_reception_factures_systeme" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_saisie_des_factures_manuelles" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_saisie_des_bons" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_validation_factures" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_annuler_validation_facture" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_edition_quittance" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_encaissements" class="menu-item">
                <a onclick="appelle_page('encaissements', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Encaisser des recettes et suivre le journal de caisse">
                    <i class="menu-icon bi bi-cash-coin"></i>
                    <div data-i18n="Caisse">Caisse</div>
                </a>
            </li>
            <li class="menu-item menu_remboursement_individuel">
                <a onclick="appelle_page('remboursement_individuel', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Dépôt mensuel et remboursement des frais payés par l'assuré">
                    <i class="menu-icon bi bi-person-check"></i>
                    <div data-i18n="Remboursement individuel">Remboursement individuel</div>
                </a>
            </li>
            @if(session()->get('userdata')['user_profil'] == '7')
            <li id="menu_factures_societes" class="menu-item">
                <a onclick="appelle_page('facture_societe_privee', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Créer et trouver les factures des sociétés (onglets)">
                    <i class="menu-icon bi bi-building"></i>
                    <div data-i18n="Factures société">Factures société</div>
                </a>
            </li>
            {{-- Pages ouvertes en onglets depuis « Factures des sociétés » : entrées masquées, pour que le menu reste actif sur chaque onglet --}}
            <li id="menu_facture_societe_privee" class="menu-item d-none" data-factures-societes aria-hidden="true"></li>
            <li id="menu_recherche_facture" class="menu-item d-none" data-factures-societes aria-hidden="true"></li>
            <li id="menu_liste_sous_societes" class="menu-item d-none" data-factures-societes aria-hidden="true"></li>
            @endif
            @endif
            {{-- <li id="menu_gestion_familles" class="menu-item">
                <a onclick="appelle_page('gestion_familles', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des familles">
                    <i class="menu-icon bi bi-person"></i>
                    <div data-i18n="Gérer les dossiers famille">Gérer les dossiers famille</div>
                </a>
            </li> --}}
            @endif
            @if((session()->get('userdata')['user_profil'] == '1')||(session()->get('userdata')['user_profil'] == '3'))
            @endif
            <!-- <li id="menu_valider_visite_patient" class="menu-item">
                <a onclick="appelle_page('valider_visite_patient', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Valider une visite d'un patient hospitalisÃƒÂ©">
                    <i class="menu-icon bi bi-check-circle-fill"></i>
                    <div data-i18n="Valider une visite">Valider une visite</div>
                </a>
            </li> -->
            @if(session()->get('userdata')['user_codpresta'] != 1)
            <li id="menu_tableau_bord" class="menu-item">
                <a onclick="appelle_page('tableau_bord', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Faire un recaputilatif périodique des bons saisis">
                    <i class="menu-icon bi bi-speedometer2"></i>
                    <div data-i18n="Vue synthétique">Vue synthétique</div>
                </a>
            </li>
            @if((session()->get('userdata')['user_profil'] == '13')||(session()->get('userdata')['user_profil'] == '14'))
            {{-- <li id="menu_facturation_interne" class="menu-item">
                <a onclick="appelle_page('facturation_interne', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Effectuer la facturation interne des hospitalisations, soins infirmiers, mise en observation et tout autre acte qui nÃ©cessite d'Ãªtre facturÃ©.">
                    <i class="menu-icon bi bi-upc-scan"></i>
                    <div data-i18n="Facturation interne">Facturation interne</div>
                </a>
            </li> --}}
            @endif
            <li id="menu_facturation_mensuelle" class="menu-item">
                <a onclick="appelle_page('facturation_mensuelle', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Valider & imprimer le bordereau de facturation du mois">
                    <i class="menu-icon bi bi-upc-scan"></i>
                    <div data-i18n="Facturation du mois">Facturation du mois</div>
                </a>
            </li>
            @endif

        <!-- PARAMETRAGE RAPIDE -->
        @if((session()->get('userdata')['user_profil'] == '1')||((session()->get('userdata')['user_profil'] == '3'))||((session()->get('userdata')['user_profil'] == '7')))
        <li class="menu-header small text-uppercase">
            <span style="{{$style_menu_entete_menu}}" class="menu-header-text">CONFIGURATION</span>
        </li>
        <li id="menu_parametrages_divers" class="menu-item">
            <a onclick="appelle_page('parametrages_divers', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Faire un paramÃ©trage divers ou donner une quelconque autorisation">
                <i class="menu-icon bi bi-gear-fill"></i>
                <div data-i18n="Paramétrages">Paramétrages</div>
            </a>
        </li>
        {{-- <li id="menu_medicaments_pharmaprod" class="menu-item">
            <a onclick="appelle_page('ajouter_produit_pharmaceutique', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Ajouter et gÃ©rer les mÃ©dicaments (remboursement)">
                <i class="menu-icon bi bi-capsule-pill"></i>
                <div data-i18n="MÃ©dicaments">MÃ©dicaments</div>
            </a>
        </li> --}}
        {{-- <li id="menu_maj_photos_g4s_parametres" class="menu-item">
            <a href="{{ route('maj_photos_g4s_form') }}" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Mise ÃƒÂ  jour des photos G4S - Traitement des mises ÃƒÂ  jour des matricules">
                <i class="menu-icon bi bi-images"></i>
                <div data-i18n="Mise ÃƒÂ  jour photos G4S">Mise ÃƒÂ  jour photos G4S</div>
            </a>
        </li> --}}
        @endif

            <!-- MENU SIEGE (PROFIL INFORMATICIEN) -->
            @if(session()->get('userdata')['user_profil'] == '7')
                            {{-- <li id="menu_collage_photo" class="menu-item">
                                <a onclick="appelle_page('collage_photo', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Coller ou remplacer la photo d'un assurÃ©">
                                    <div data-i18n="Associer une photo">Associer une photo</div>
                                </a>
                            </li>
                            <li id="menu_maj_photos_g4s" class="menu-item">
                                <a href="{{ route('maj_photos_g4s_form') }}" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Mise Ã  jour des photos G4S - Traitement des mises Ã  jour des matricules">
                                    <i class="menu-icon bi bi-arrow-clockwise"></i>
                                    <div data-i18n="Actualiser les portraits G4S">Actualiser les portraits G4S</div>
                                </a>
                            </li> --}}
                    @if(session()->get('userdata')['user_profil'] == '7' || session()->get('userdata')['user_profil'] == '3' )
                    {{-- <li id="menu_gestion_electronique" class="menu-item">
                        <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon bi bi-cloud-arrow-up-fill"></i>
                            <div data-i18n="Gestion Ã©lectronique">Gestion Ã©lectronique</div>
                        </a>
                        <ul class="menu-sub">
                            <li id="menu_gestion_electronique_familles" class="menu-item">
                                <a onclick="appelle_page('gestion_electronique_familles', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Ouvrir la page de gestion Ã©lectronique des familles">
                                    <div data-i18n="Dossiers famille">Dossiers famille</div>
                                </a>
                            </li>
                        </ul>
                    </li> --}}
                    @endif
                    {{-- <li class="menu-item">
                        <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                            <div data-i18n="Factures des sociétés">Factures des sociétés</div>
                        </a>
                        <ul class="menu-sub">
                            <li id="menu_facture_societe_privee" class="menu-item">
                                <a onclick="appelle_page('facture_societe_privee', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Etablir la facture d'une sociÃ©tÃ© privÃ©e">
                                    <div data-i18n="Créer une facture">Créer une facture</div>
                                </a>
                            </li>
                            <li id="menu_recherche_facture" class="menu-item">
                                <a onclick="appelle_page('recherche_facture', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher, modifier ou supprimer une facture d'une sociÃ©tÃ© privÃ©e">
                                    <div data-i18n="Trouver une facture">Trouver une facture</div>
                                </a>
                            </li>
                            <li id="menu_point_factures_societes_privees" class="menu-item">
                                <a onclick="appelle_page('point_factures_societes_privees', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Faire le point des factures des sociÃ©tÃ©s privÃ©es">
                                    <div data-i18n="Situation des factures">Situation des factures</div>
                                </a>
                            </li> --}}
                            {{-- <li id="menu_liste_sous_societes" class="menu-item">
                                <a onclick="appelle_page('liste_sous_societes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gérer les sous-sociétés">
                                    <div data-i18n="Liste des sous-sociétés">Liste des sous-sociétés</div>
                                </a>
                            </li> --}}
                        {{-- </ul>
                    </li> --}}
                    {{-- <li class="menu-item active">
                        <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class='menu-icon bi bi-credit-card-fill'></i>
                            <div data-i18n="Pilotage des cartes">Pilotage des cartes</div>
                        </a>
                        <ul class="menu-sub">
                            <li id="menu_edition_cartes" class="menu-item">
                                <a onclick="appelle_page('edition_cartes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Impression des cartes d'assurances">
                                    <div data-i18n="Production des cartes">Production des cartes</div>
                                </a>
                            </li>
                            <li id="menu_edition_badges" class="menu-item">
                                <a onclick="appelle_page('edition_badges', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Impression des badges">
                                    <div data-i18n="Production des badges">Production des badges</div>
                                </a>
                            </li>
                            <li id="menu_remise_cartes" class="menu-item">
                                <a onclick="appelle_page('remise_cartes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Remise de cartes">
                                    <div data-i18n="Remise des supports carte">Remise des supports carte</div>
                                </a>
                            </li>
                            <li id="menu_registre_remise_cartes" class="menu-item">
                                <a onclick="appelle_page('registre_remise_cartes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Registre numÃ©rique de remise de cartes">
                                    <div data-i18n="Registre numÃ©rique de remise de cartes">Registre numÃ©rique de remise de cartes</div>
                                </a>
                            </li>
                            <li id="menu_etat_cartes_editees" class="menu-item">
                                <a onclick="appelle_page('etat_cartes_editees', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Etat des cartes Ã©ditÃ©es">
                                    <div data-i18n="Etat cartes Ã©ditÃ©es">Etat cartes Ã©ditÃ©es</div>
                                </a>
                            </li>
                            <li id="menu_detail_cartes_editees" class="menu-item">
                                <a onclick="appelle_page('detail_cartes_editees', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="DÃ©tail des cartes Ã©ditÃ©es">
                                    <div data-i18n="DÃ©tail cartes Ã©ditÃ©es">DÃ©tail cartes Ã©ditÃ©es</div>
                                </a>
                            </li>
                            <li id="menu_bordereau_edition_cartes" class="menu-item">
                                <a onclick="appelle_page('bordereau_edition_cartes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Bordereau d'Ã©dition des cartes">
                                    <div data-i18n="Bordereau d'Ã©dition des cartes">Bordereau d'Ã©dition des cartes</div>
                                </a>
                            </li>
                            {{-- <li id="menu_cartes_editees_du_jour" class="menu-item">
                                <a onclick="appelle_page('cartes_editees_du_jour', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Cartes Ã©ditÃ©es du jour">
                                    <div data-i18n="Cartes Ã©ditÃ©es du jour">Cartes Ã©ditÃ©es du jour</div>
                                </a>
                            </li>

                        </ul>
                    </li> --}}
                    {{-- <li id="menu_distribution_bons" class="menu-item">
                        <a onclick="appelle_page('distribution_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Distribution des bons">
                            <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                            <div data-i18n="Répartition des supports">Répartition des supports</div>
                        </a>
                    </li> --}}
                    {{-- <li id="menu_visualisation_sortie" class="menu-item">
                        <a onclick="appelle_page('visualisation_sortie', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Visualisation sortie">
                            <i class="menu-icon bi bi-plus-circle-fill"></i>
                            <div data-i18n="Consultation finale">Consultation finale</div>
                        </a>
                    </li>
                    <li id="menu_seuil_stock" class="menu-item">
                        <a onclick="appelle_page('seuil_stock', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="VÃƒÂ©rifier un stock par seuil">
                            <i class="menu-icon bi bi-plus-circle-fill"></i>
                            <div data-i18n="Niveau de stock">Niveau de stock</div>
                        </a>
                    </li> --}}
                {{-- </ul>
            </li> --}}
            {{-- <li class="menu-item active">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                <i class='menu-icon bi bi-folder-fill'></i>
                <div data-i18n="Service comptabilitÃ©">Service comptabilité</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                            <div data-i18n="Mouvement de caisse">Mouvement de caisse</div>
                        </a>
                        <ul class="menu-sub">
                            <li id="menu_encaissements" class="menu-item">
                                <a onclick="appelle_page('encaissements', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Effectuer une opÃ©ration de caisse">
                                    <div data-i18n="Encaisser des recettes">Encaisser des recettes</div>
                                </a>
                            </li>
                            <li id="menu_edition_etats_comptabilite" class="menu-item">
                                <a onclick="appelle_page('edition_etats_comptabilite', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Editer des Ã©tats de la comptabilitÃ©">
                                    <div data-i18n="Edition des Ã©tats">Edition des Ã©tats</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="menu-item">
                        <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                            <div data-i18n="Gestion prÃ©lÃ¨vements">Gestion prÃ©lÃ¨vements</div>
                        </a>
                        <ul class="menu-sub">
                            <li id="menu_aller_prelevement" class="menu-item">
                                <a onclick="appelle_page('aller_prelevement', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Fichier aller prÃ©lÃ¨vement">
                                    <div data-i18n="Aller prÃ©lÃ¨vement">Aller prÃ©lÃ¨vement</div>
                                </a>
                            </li>
                            <li id="menu_retour_prelevement" class="menu-item">

                                <a onclick="appelle_page('retour_prelevement', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Fichier retour prÃ©lÃ¨vement">
                                    <div data-i18n="Retour prÃ©lÃ¨vement">Retour prÃ©lÃ¨vement</div>
                                </a>
                            </li>
                            <li id="menu_retours_prelevements_solde" class="menu-item">
                                <a onclick="appelle_page('retours_prelevements_solde', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Consulter les retours de prÃ©lÃ¨vements Ã  la solde">
                                    <div data-i18n="Ajustement des soldes">Ajustement des soldes</div>
                                </a>
                            </li>
                            <li id="menu_retours_banque" class="menu-item">
                                <a onclick="appelle_page('retours_banque', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Consulter les encaissements par banque">
                                    <div data-i18n="Recettes par établissement">Recettes par établissement</div>
                                </a>
                            </li>
                            <li id="menu_situation_prelevements" class="menu-item">
                                <a onclick="appelle_page('situation_prelevements', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir la situation de prÃ©lÃ¨vement d'un assurÃ©">
                                    <div data-i18n="Situation/PrÃ©lÃ¨vements">Situation/PrÃ©lÃ¨vements</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="menu-item">
                        <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                            <div data-i18n="Pilotage des commissions">Pilotage des commissions</div>
                        </a>
                        <ul class="menu-sub">
                            <li id="menu_validation_commissions" class="menu-item">
                                <a onclick="appelle_page('validation_commissions', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Validation des commissions">
                                    <div data-i18n="Valider les commissions">Valider les commissions</div>
                                </a>
                            </li>
                            <li id="menu_paiement_commissions" class="menu-item">
                                <a onclick="appelle_page('paiement_commissions', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Paiement des commissions">
                                    <div data-i18n="Verser les commissions">Verser les commissions</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li class="menu-item active">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                <i class='menu-icon bi bi-folder-fill'></i>
                <div data-i18n="Équipe réclamations">Équipe réclamations</div>
                </a>
                <ul class="menu-sub">
                    <li id="menu_reception_factures_box" class="menu-item">
                        <a onclick="appelle_page('reception_factures_box', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="RÃ©ceptionner les factures au rez-de-chaussÃ©e">
                            <i class="menu-icon bi bi-upc-scan"></i>
                            <div data-i18n="VÃ©rification factures box">VÃ©rification factures box</div>
                        </a>
                    </li> --}}
                    @if(session()->get('userdata')['user_profil'] < '10')
            {{-- <li id="menu_bordereau_prestataire" class="menu-item">
                <a onclick="appelle_page('facturation_prestataire', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Visualiser le bordereau mensuel d'un prestataire">
                    <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                    <div data-i18n="Synthèse partenaire soins">Synthèse partenaire soins</div>
                </a>
            </li> --}}
            @endif
                    {{-- <li class="menu-item">
                        <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                            <div data-i18n="RÃ©ception des factures">RÃ©ception des factures</div>
                        </a>
                        <ul class="menu-sub">
                            <li id="menu_reception_factures_systeme" class="menu-item">
                                <a onclick="appelle_page('reception_factures_systeme', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="RÃ©ception et saisie automatique des factures gÃ©nÃ©rÃ©es dans le systÃ¨me">
                                    <div data-i18n="Factures imprimÃ©es">Factures imprimÃ©es</div>
                                </a>
                            </li>
                            <li id="menu_saisie_des_factures_manuelles" class="menu-item">
                                <a onclick="appelle_page('saisie_des_factures_manuelles', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="RÃƒÂ©ception et saisie des factures manuelles">
                                    <div data-i18n="Factures saisies">Factures saisies</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li id="menu_saisie_des_bons" class="menu-item">
                        <a onclick="appelle_page('saisie_des_bons', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Saisie et modification des bons">
                            <div data-i18n="Saisie des bons">Saisie des bons</div>
                        </a>
                    </li>
                    <li class="menu-item menu_remboursement_individuel">
                        <a onclick="appelle_page('remboursement_individuel', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Dépôt mensuel et remboursement des frais payés par l'assuré">
                            <div data-i18n="Remboursement individuel">Remboursement individuel</div>
                        </a>
                    </li>
                    <li id="menu_validation_factures" class="menu-item">
                        <a onclick="appelle_page('validation_factures', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Validation ou modification des factures dÃ©jÃ  saisies">
                            <div data-i18n="Contrôler les factures">Contrôler les factures</div>
                        </a>
                    </li>
                    <li id="menu_annuler_validation_facture" class="menu-item">
                        <a onclick="appelle_page('annuler_validation_facture', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Annuler des factures dÃ©jÃ  validÃ©es">
                            <div data-i18n="Annuler un contrôle">Annuler un contrôle</div>
                        </a>
                    </li>
                    <li id="menu_edition_quittance" class="menu-item">
                        <a onclick="appelle_page('edition_quittance', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Edition de quittance pour rÃ¨glement">
                            <div data-i18n="Créer une quittance">Créer une quittance</div>
                        </a>
                    </li>
                    <li id="menu_rechercher_factures" class="menu-item">
                        <a onclick="appelle_page('rechercher_factures', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher une facture dÃ©posÃ©e par un prestataire">
                            <div data-i18n="Chercher une facture">Chercher une facture</div>
                        </a>
                    </li>
                    <li id="menu_rechercher_assure" class="menu-item">
                        <a onclick="appelle_page('rechercher_assure', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher un assurÃ©">
                            <div data-i18n="Rechercher un assurÃ©">Rechercher un assurÃ©</div>
                        </a>
                    </li>
                    <li id="menu_edition_convention" class="menu-item">
                        <a onclick="appelle_page('edition_de_convetion');"  style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Ã‰dition de conventions prestataires">
                            <div data-i18n="Ã‰dition convention">Ã‰dition convention</div>
                        </a>
                    </li>
                    <li id="menu_rechercher_prestataire" class="menu-item">
                        <a onclick="appelle_page('rechercher_prestataire', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher des prestataires dans une localitÃ©">
                            <i class="menu-icon bi bi-building"></i>
                            <div data-i18n="Trouver un partenaire">Trouver un partenaire</div>
                        </a>
                    </li>
                    <li id="menu_bordereau_de_paie" class="menu-item">
                        <a onclick="appelle_page('bordereau_de_paie', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Imprimer le bordeareau de paie">
                            <div data-i18n="Synthèse rémunérations">Synthèse rémunérations</div>
                        </a>
                    </li>
                    <li id="menu_bordereau_de_paie" class="menu-item">
                        <a onclick="appelle_page('enregistrer_tarif_prestataire', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Afficher tarif prestataires">
                            <div data-i18n="Tarifs partenaires">Tarifs partenaires</div>
                        </a>
                    </li>
                    <li id="menu_user_validation_sinistre" class="menu-item">
                        <a onclick="appelle_page('user_validation_sinistre', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir les validations effectuÃ©es par les agents du sinistre">
                            <div data-i18n="Historique des validations">Historique des validations</div>
                        </a>
                    </li>
                    <li id="menu_user_validation_sinistre" class="menu-item">
                        <a onclick="appelle_page('factures_deposes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir les factures dÃ©posÃ©es">
                            <div data-i18n="Factures dÃ©posÃ©es">Factures dÃ©posÃ©es</div>
                        </a>
                    </li> --}}
                    <!--
                    <li id="menu_medic_pathologie" class="menu-item">
                        <a onclick="appelle_page('medic_pathologie', '', 'oui','sinistre.jpg','Gestion des mÃƒÂ©dicaments et pathologies lourdes')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des mÃƒÂ©dicaments et pathologies lourdes">
                            <div data-i18n="MÃƒÂ©dic. & pathologies">MÃƒÂ©dic. & pathologies</div>
                        </a>
                    </li>
                    <li id="menu_situation_de_bon" class="menu-item">
                        <a onclick="appelle_page('situation_de_bon', '', 'oui','sinistre.jpg','Situation des bons ÃƒÂ©mis')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Situation des bons ÃƒÂ©mis">
                            <div data-i18n="Situation des supports">Situation des supports</div>
                        </a>
                    </li> -->
            {{-- <li class="menu-item active">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                <i class='menu-icon bi bi-folder-fill'></i>
                <div data-i18n="Service rÃ¨glement">Service rÃ¨glement</div>
                </a>
                <ul class="menu-sub">
                    <li id="menu_reglement_facture" class="menu-item">
                        <a onclick="appelle_page('reglement_facture', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Effectuer un rÃ¨glement de factures d'un prestataire">
                            <div data-i18n="RÃ¨glement factures">RÃ¨glement factures</div>
                        </a>
                    </li>
                    <!-- <li id="menu_reglement_factures" class="menu-item">
                        <a onclick="appelle_page('reglement_factures', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="RÃƒÂ¨glement des factures.">
                            <i class="menu-icon bi bi-cart-fill"></i>
                            <div data-i18n="RÃƒÂ¨glement des factures">RÃƒÂ¨glement des factures</div>
                        </a>
                    </li> -->
                    <li id="menu_remise_cheque" class="menu-item">
                        <a onclick="appelle_page('remise_cheque', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Effectuer ou modifier une remise de chÃ¨que">
                            <div data-i18n="Vue détaillée">Vue détaillée</div>
                        </a>
                    </li>
                    <li id="menu_edition_cheque" class="menu-item">
                        <a onclick="appelle_page('edition_cheque', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Editer simplement un chÃ¨que pour un prestataire">
                            <div data-i18n="Edition de chÃ¨que">Edition de chÃ¨que</div>
                        </a>
                    </li>
                    <li id="menu_cheques_reedites" class="menu-item">
                        <a onclick="appelle_page('cheques_reedites', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher un chÃ¨que qui a Ã©tÃ© rÃ©editÃ© ou rÃ©editer un chÃ¨que">
                            <div data-i18n="ChÃ¨ques rÃ©ditÃ©s">ChÃ¨ques rÃ©ditÃ©s</div>
                        </a>
                    </li>
                    <li id="menu_cheques_en_instance" class="menu-item">
                        <a onclick="appelle_page('cheques_en_instance', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="VÃ©rifier si un prestataire a un chÃ¨que en instance">
                            <div data-i18n="ChÃ¨ques en instance">ChÃ¨ques en instance</div>
                        </a>
                    </li>
                    <li id="menu_alerter_prestataire_cheque_disponible" class="menu-item">
                        <a onclick="appelle_page('alerter_prestataire_cheque_disponible', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Alerter un prestataire pour la disponibilitÃ© d'un chÃ¨que">
                            <div data-i18n="DisponibilitÃ© de chÃ¨ques">DisponibilitÃ© de chÃ¨ques</div>
                        </a>
                    </li>
                    <li id="menu_procuration" class="menu-item">
                        <a onclick="appelle_page('procuration', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des procurations">
                            <div data-i18n="Mandats autorisés">Mandats autorisés</div>
                        </a>
                    </li>
                    <li id="menu_points_global_des_cheques" class="menu-item">
                        <a onclick="appelle_page('points_global_des_cheques', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Point global des chÃ¨ques">
                            <div data-i18n="Point glob. chÃ¨ques">Point glob. chÃ¨ques</div>
                        </a>
                    </li>
                    <!-- <li id="menu_type_rangement" class="menu-item">
                        <a onclick="appelle_page('type_rangement', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Scanner ou imprimer une attestation de non redevance">
                            <div data-i18n="Attestation de dispense">Attestation de dispense</div>
                        </a>
                    </li>
                    <li id="menu_type_rangement" class="menu-item">
                        <a onclick="appelle_page('type_rangement', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des procurations">
                            <div data-i18n="Mandats autorisés">Mandats autorisés</div>
                        </a>
                    </li> -->
                    <!-- <li id="menu_type_rangement" class="menu-item">
                        <a onclick="appelle_page('type_rangement', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des banques">
                            <div data-i18n="Institutions bancaires">Institutions bancaires</div>
                        </a>
                    </li> -->
                </ul>
            </li> --}}
            {{-- <li class="menu-item active">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                <i class='menu-icon bi bi-folder-fill'></i>
                <div data-i18n="Classement documentaire">Classement documentaire</div>
                </a>
                <ul class="menu-sub">
                    <li id="menu_archiver_document" class="menu-item">
                        <a onclick="appelle_page('archiver_document', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Archiver un document">
                            <div data-i18n="Classer un document">Classer un document</div>
                        </a>
                    </li>
                    <li id="menu_lot_rangement" class="menu-item">
                        <a onclick="appelle_page('lot_rangement', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Lot de rangement">
                            <div data-i18n="Dossier de classement">Dossier de classement</div>
                        </a>
                    </li>
                    <li id="menu_emprunter_document" class="menu-item">
                        <a onclick="appelle_page('emprunter_document', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Emprunt de document">
                            <div data-i18n="Prêter un document">Prêter un document</div>
                        </a>
                    </li>
                    <li id="menu_cheques_reedites" class="menu-item">
                        <a onclick="appelle_page('cheques_reedites', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher un chÃ¨que qui a Ã©tÃ© rÃ©Ã©ditÃ© ou rÃ©Ã©diter un chÃ¨que">
                            <div data-i18n="ChÃ¨ques rÃ©Ã©ditÃ©s">ChÃ¨ques rÃ©Ã©ditÃ©s</div>
                        </a>
                    </li>
                    <li id="menu_parametres_archivage" class="menu-item">
                        <a onclick="appelle_page('parametres_archivage', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="ParamÃ¨tres d'archivage">
                            <div data-i18n="ParamÃ¨tres d'archivage">ParamÃ¨tres d'archivage</div>
                        </a>
                    </li>
                </ul>
            </li> --}}
            {{-- <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                <i class='menu-icon bi bi-folder-fill'></i>
                <div data-i18n="Stock des supports">Stock des supports</div>
                </a>
                <ul class="menu-sub">
                    <li id="menu_commande_bons" class="menu-item">
                        <a onclick="appelle_page('commande_bons', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Commande de bons">
                            <div data-i18n="Demander des supports">Demander des supports</div>
                        </a>
                    </li>
                    <li id="menu_livraison_bons" class="menu-item">
                        <a onclick="appelle_page('livraison_bons', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Livraison de bons">
                            <div data-i18n="Livrer des supports">Livrer des supports</div>
                        </a>
                    </li>
                    <li id="menu_approvisionner_site" class="menu-item">
                        <a onclick="appelle_page('approvisionner_site', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Approvisionner un site de distribution">
                            <div data-i18n="Alimenter un point de service">Alimenter un point de service</div>
                        </a>
                    </li>
                    <li id="menu_visualiser_stocks" class="menu-item">
                        <a onclick="appelle_page('visualiser_stocks', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Visualiser les stocks de bons">
                            <div data-i18n="Consulter les stocks">Consulter les stocks</div>
                        </a>
                    </li>
                </ul>
            </li> --}}

            @endif

            <!-- SIEGE (PRODUCTION) -->
            @if(session()->get('userdata')['user_profil'] == '2')
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">POLE ASSURANCES</span>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class='menu-icon bi bi-person'></i>
                    <div data-i18n="Dossiers famille">Dossiers famille</div>
                </a>
                <ul class="menu-sub">
                    <li id="menu_procedure_souscription" class="menu-item">
                        <a onclick="appelle_page('procedure_souscription', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="CrÃ©er un nouveau client, crÃ©er une police, crÃ©er un produit, faire des incorporations familiales">
                            <div data-i18n="ProcÃ©dure souscription">ProcÃ©dure souscription</div>
                        </a>
                    </li>
                    <li id="menu_gestion_familles" class="menu-item">
                        <a onclick="appelle_page('gestion_familles', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des familles">
                            <div data-i18n="Gérer les dossiers famille">Gérer les dossiers famille</div>
                        </a>
                    </li>
                    <li id="menu_collage_photo" class="menu-item">
                        <a onclick="appelle_page('collage_photo', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Coller ou remplacer la photo d'un assurÃƒÂ©">
                            <div data-i18n="Associer une photo">Associer une photo</div>
                        </a>
                    </li>
                </ul>
            </li>
            {{-- Factures des sociétés : menu masqué pour tous les profils
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class='menu-icon bi bi-upc-scan'></i>
                    <div data-i18n="Factures des sociÃ©tÃ©s">Factures des sociÃ©tÃ©s</div>
                </a>
                <ul class="menu-sub">
                    <li id="menu_facture_societe_privee" class="menu-item">
                        <a onclick="appelle_page('facture_societe_privee', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Etablir la facture d'une sociÃƒÂ©tÃƒÂ© privÃƒÂ©e">
                            <div data-i18n="Créer une facture">Créer une facture</div>
                        </a>
                    </li>
                    <li id="menu_recherche_facture" class="menu-item">
                        <a onclick="appelle_page('recherche_facture', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher, modifier ou supprimer une facture d'une sociÃƒÂ©tÃƒÂ© privÃƒÂ©e">
                            <div data-i18n="Trouver une facture">Trouver une facture</div>
                        </a>
                    </li>
                    <li id="menu_liste_sous_societes" class="menu-item">
                        <a onclick="appelle_page('liste_sous_societes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="GÃ©rer les sous-sociÃ©tÃ©s">
                            <div data-i18n="Liste des sous-sociÃ©tÃ©s">Liste des sous-sociÃ©tÃ©s</div>
                        </a>
                    </li>
                </ul>
            </li> --}}
            <li id="menu_situation_prelevements" class="menu-item">
                <a onclick="appelle_page('situation_prelevements', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir la situation de prÃ©lÃ¨vement d'un assurÃ©">
                <div data-i18n="Situation/PrÃ©lÃ¨vements">Situation/PrÃ©lÃ¨vements</div>
                </a>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class='menu-icon bi bi-credit-card-fill'></i>
                    <div data-i18n="Pilotage des cartes">Pilotage des cartes</div>
                </a>
                <ul class="menu-sub">
                    <li id="menu_bordereau_edition_cartes" class="menu-item">
                        <a onclick="appelle_page('bordereau_edition_cartes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Bordereau d'Ã©dition des cartes">
                            <div data-i18n="Bordereau d'Ã©dition des cartes">Bordereau d'Ã©dition des cartes</div>
                        </a>
                    </li>
                    <li id="menu_edition_cartes" class="menu-item">
                        <a onclick="appelle_page('edition_cartes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Impression des cartes d'assurances">
                            <div data-i18n="Production des cartes">Production des cartes</div>
                        </a>
                    </li>
                    <li id="menu_edition_badges" class="menu-item">
                        <a onclick="appelle_page('edition_badges', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Impression des badges">
                            <div data-i18n="Production des badges">Production des badges</div>
                        </a>
                    </li>
                    <li id="menu_remise_cartes" class="menu-item">
                        <a onclick="appelle_page('remise_cartes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Remise de cartes">
                            <div data-i18n="Remise des supports carte">Remise des supports carte</div>
                        </a>
                    </li>
                    <li id="menu_registre_remise_cartes" class="menu-item">
                                <a onclick="appelle_page('registre_remise_cartes', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Registre numÃ©rique de remise de cartes">
                                    <div data-i18n="Registre numÃ©rique de remise de cartes">Registre numÃ©rique de remise de cartes</div>
                                </a>
                    </li>
                    <li id="menu_etat_cartes_editees" class="menu-item">
                        <a onclick="appelle_page('etat_cartes_editees', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Etat des cartes Ã©ditÃ©es">
                            <div data-i18n="Etat cartes Ã©ditÃ©es">Etat cartes Ã©ditÃ©es</div>
                        </a>
                    </li>
                    <li id="menu_detail_cartes_editees" class="menu-item">
                        <a onclick="appelle_page('detail_cartes_editees', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="DÃ©tail des cartes Ã©ditÃ©es">
                            <div data-i18n="DÃ©tail cartes Ã©ditÃ©es">DÃ©tail cartes Ã©ditÃ©es</div>
                        </a>
                    </li>

                </ul>
            </li>
            {{-- <li id="menu_distribution_bons" class="menu-item">
                <a onclick="appelle_page('distribution_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Distribution des bons">
                    <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                    <div data-i18n="Répartition des supports">Répartition des supports</div>
                </a>
            </li> --}}
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                <i class='menu-icon bi bi-folder-fill'></i>
                <div data-i18n="Stock des supports">Stock des supports</div>
                </a>
                <ul class="menu-sub">
                    <li id="menu_commande_bons" class="menu-item">
                        <a onclick="appelle_page('commande_bons', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Commande de bons">
                            <div data-i18n="Demander des supports">Demander des supports</div>
                        </a>
                    </li>
                    <li id="menu_livraison_bons" class="menu-item">
                        <a onclick="appelle_page('livraison_bons', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Livraison de bons">
                            <div data-i18n="Livrer des supports">Livrer des supports</div>
                        </a>
                    </li>
                    <li id="menu_approvisionner_site" class="menu-item">
                        <a onclick="appelle_page('approvisionner_site', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Approvisionner un site de distribution">
                            <div data-i18n="Alimenter un point de service">Alimenter un point de service</div>
                        </a>
                    </li>
                    <li id="menu_visualiser_stocks" class="menu-item">
                        <a onclick="appelle_page('visualiser_stocks', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Visualiser les stocks de bons">
                            <div data-i18n="Consulter les stocks">Consulter les stocks</div>
                        </a>
                    </li>
                    <li id="menu_visualisation_sortie" class="menu-item">
                        <a onclick="appelle_page('visualisation_sortie', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Visualisation sortie">
                            <i class="menu-icon bi bi-plus-circle-fill"></i>
                            <div data-i18n="Consultation finale">Consultation finale</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bi-person-badge-fill"></i>
                    <div data-i18n="Consultation siÃ¨ge">Consultation siÃ¨ge</div>
                </a>
                <ul class="menu-sub">
                    @if($bon_numerique == 0)
                    <li id="menu_consultation_clinique" class="menu-item">
                        <a onclick="appelle_page('consultation_clinique', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Editer un bon de consultation">
                            <i class="menu-icon bi bi-person-fill"></i>
                            <div data-i18n="Demande de consultation">Demande de consultation</div>
                        </a>
                    </li>
                    @else
                    <li id="menu_consultation_clinique_numerique" class="menu-item">
                        <a onclick="appelle_page('consultation_clinique_numerique', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Editer un bon de consultation">
                            <i class="menu-icon bi bi-person-fill"></i>
                            <div data-i18n="Demande de consultation">Demande de consultation</div>
                        </a>
                    </li>
                    @endif
                    <li id="menu_code_affection" class="menu-item">
                        <a onclick="appelle_page('code_affection', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Renseigner les codes d'affection d'un bon">
                            <i class="menu-icon bi bi-plus-circle-fill"></i>
                            <div data-i18n="Diagnostic et ordonnance">Diagnostic et ordonnance</div>
                        </a>
                    </li>
                    <li id="menu_imprimer_bon" class="menu-item">
                        <a onclick="appelle_page('imprimer_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Imprimer un bon dÃ©jÃ  enregistrÃ©">
                            <i class="menu-icon tf-icons bi-printer-fill"></i>
                            <div data-i18n="Éditer la prise en charge">Éditer la prise en charge</div>
                        </a>
                    </li>
                    <li id="menu_annuler_bon" class="menu-item">
                        <a onclick="appelle_page('annuler_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Annuler un bon dÃ©jÃ  enregistrÃ©">
                            <i class="menu-icon bi bi-x-circle-fill"></i>
                            <div data-i18n="Annuler la prise en charge">Annuler la prise en charge</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li id="menu_visualisation" class="menu-item">
                <a onclick="appelle_page('visualisation', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="VÃ©rifier l'Ã©tat d'une prise en charge / Imprimer une prise en charge">
                    <i class="menu-icon tf-icons bi-eye-fill"></i>
                    <div data-i18n="Consulter l'état">Consulter l'état</div>
                </a>
            </li>

            @endif

            <!-- SIEGE (COMPTABILITE) : comptabilité et administrateur -->
            @if((session()->get('userdata')['user_profil'] == '6')||(session()->get('userdata')['user_profil'] == '1')||(session()->get('userdata')['user_profil'] == '1'))
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">CAISSE</span>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class='menu-icon bi bi-calculator-fill'></i>
                    <div data-i18n="Opérations de caisse">Opérations de caisse</div>
                </a>
                <ul class="menu-sub">
                    <li id="menu_encaissements" class="menu-item">
                        <a onclick="appelle_page('encaissements', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Effectuer une opération de caisse">
                            <div data-i18n="Encaisser des recettes">Encaisser des recettes</div>
                        </a>
                    </li>
                    <li class="menu-item menu_remboursement_individuel">
                        <a onclick="appelle_page('remboursement_individuel', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Payer les remboursements individuels validés">
                            <div data-i18n="Remboursements Indiv.">Remboursements Indiv.</div>
                        </a>
                    </li>
                    
                </ul>
            </li>
            @endif

            <!-- SIEGE (SINISTRE) : sinistre et administrateur -->
            @if((session()->get('userdata')['user_profil'] == '4')||(session()->get('userdata')['user_profil'] == '1'))
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">POLE CONTENTIEUX</span>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-receipt"></i>
                    <div data-i18n="Réception et contrôle">Réception et contrôle</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_reception_factures_box" class="menu-item">
                <a onclick="appelle_page('reception_factures_box', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Réceptionner les factures au rez-de-chaussée">
                    <i class="menu-icon bi bi-eye-fill"></i>
                    <div data-i18n="Vérification factures box">Vérification factures box</div>
                </a>
            </li>
            @if(session()->get('userdata')['user_profil'] < '10')
            <li id="menu_bordereau_prestataire" class="menu-item">
                <a onclick="appelle_page('facturation_prestataire', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Visualiser le bordereau mensuel d'un prestataire">
                    <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                    <div data-i18n="Synthèse partenaire soins">Synthèse partenaire soins</div>
                </a>
            </li>
            @endif
            <li id="menu_facturation" class="menu-item">
                <a onclick="appelle_page('reception_factures_systeme', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Réception, contrôle, règlement et quittance des factures des prestataires">
                    <i class="menu-icon bi bi-receipt"></i>
                    <div data-i18n="Factures prestataires">Factures prestataires</div>
                </a>
            </li>
            {{-- Pages ouvertes depuis la barre latérale de « Factures prestataires » : entrées masquées, gardées pour que le menu reste actif sur chaque onglet --}}
            <li id="menu_reception_factures_systeme" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_saisie_des_factures_manuelles" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_saisie_des_bons" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_validation_factures" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_annuler_validation_facture" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            <li id="menu_edition_quittance" class="menu-item d-none" data-facturation aria-hidden="true"></li>
            {{-- Le profil 1 a déjà la caisse dans la section CAISSE --}}
            @if(session()->get('userdata')['user_profil'] == '4')
            <li id="menu_encaissements" class="menu-item">
                <a onclick="appelle_page('encaissements', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Encaisser des recettes et suivre le journal de caisse">
                    <i class="menu-icon bi bi-cash-coin"></i>
                    <div data-i18n="Caisse">Caisse</div>
                </a>
            </li>
            @endif
                </ul>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-search"></i>
                    <div data-i18n="Recherches et partenaires">Recherches et partenaires</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_rechercher_factures" class="menu-item">
                <a onclick="appelle_page('rechercher_factures', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher une facture déposée par un prestataire">
                    <i class="menu-icon bi bi-search"></i>
                    <div data-i18n="Chercher une facture">Chercher une facture</div>
                </a>
            </li>
            <li id="menu_rechercher_assure" class="menu-item">
                <a onclick="appelle_page('rechercher_assure', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher un assuré">
                    <i class="menu-icon bi bi-person-fill"></i>
                    <div data-i18n="Rechercher un assuré">Rechercher un assuré</div>
                </a>
            </li>
            <li id="menu_edition_convention" class="menu-item">
                <a onclick="appelle_page('edition_de_convetion');"  style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Édition de conventions prestataires">
                    <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                    <div data-i18n="Édition convention">Édition convention</div>
                </a>
            </li>
            <li id="menu_rechercher_prestataire" class="menu-item">
                <a onclick="appelle_page('rechercher_prestataire', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher des prestataires dans une localité"><i class="menu-icon bi bi-building"></i>
                    <div data-i18n="Trouver un partenaire">Trouver un partenaire</div>
                </a>
            </li>
            <li id="menu_bordereau_de_paie" class="menu-item">
                        <a onclick="appelle_page('enregistrer_tarif_prestataire', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Afficher les tarifs des prestataires ou des clients"><i class="menu-icon bi bi-file-earmark-text-fill"></i>
                            <div data-i18n="Tarifs partenaires">Tarifs partenaires</div>
                        </a>
            </li>
            @if(session()->get('userdata')['user_acces'] == 4)
            <li id="menu_bordereau_de_paie" class="menu-item">
                <a onclick="appelle_page('bordereau_de_paie', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Imprimer le bordeareau de paie">
                    <div data-i18n="Synthèse rémunérations">Synthèse rémunérations</div>
                </a>
            </li>
            @endif
                </ul>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-clipboard2-check"></i>
                    <div data-i18n="Historique et ordonnances">Historique et ordonnances</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_user_validation_sinistre" class="menu-item">
                <a onclick="appelle_page('user_validation_sinistre', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir les validations effectuées par les agents du sinistre">
                    <i class="menu-icon bi bi-check-circle-fill"></i>
                    <div data-i18n="Historique des validations">Historique des validations</div>
                </a>
            </li>
            @if(session()->get('userdata')['user_profil'] == '4')
            <li id="menu_verifier_prescription" class="menu-item">
                <a onclick="appelle_page('verifier_prescription', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Vérifier les médicaments prescrits sur un bon de pharmacie">
                    <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                    <div data-i18n="Vérifier prescription">Vérifier prescription</div>
                </a>
            </li>
            @endif
                </ul>
            </li>
            <!--<li id="menu_afficher_tarif_prestataire" class="menu-item">-->
            <!--    <a onclick="appelle_page('afficher_tarif_prestataire', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Afficher les tarifs des prestataires ou des clients">-->
            <!--        <div data-i18n="Tarifs partenaires">Tarifs partenaires</div>-->
            <!--    </a>-->
            <!--</li>-->
            <!--
            <li id="menu_medic_pathologie" class="menu-item">
                <a onclick="appelle_page('medic_pathologie', '', 'oui','sinistre.jpg','Gestion des médicaments et pathologies lourdes')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des médicaments et pathologies lourdes">
                    <div data-i18n="Médic. & pathologies">Médic. & pathologies</div>
                    <i class="menu-icon bi bi-arrow-right-circle-fill"></i>
                </a>
            </li>
            <li id="menu_situation_de_bon" class="menu-item">
                <a onclick="appelle_page('situation_de_bon', '', 'oui','sinistre.jpg','Situation des bons émis')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Situation des bons émis">
                    <div data-i18n="Situation des supports">Situation des supports</div>
                    <i class="menu-icon bi bi-arrow-right-circle-fill"></i>
                </a>
            </li> -->
            @endif

            <!-- SIEGE (REGLEMENT) -->
            @if(session()->get('userdata')['user_profil'] == '5')
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">POLE PAIEMENTS</span>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-cash-stack"></i>
                    <div data-i18n="Règlements prestataires">Règlements prestataires</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_reglement_facture" class="menu-item">
                <a onclick="appelle_page('reglement_facture', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Effectuer un règlement de factures d'un prestataire">
                    <i class="menu-icon bi bi-upc-scan"></i>
                    <div data-i18n="Règlement factures">Règlement factures</div>
                </a>
            </li>
            <!-- <li id="menu_reglement_factures" class="menu-item">
                <a onclick="appelle_page('reglement_factures', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Règlement des factures.">
                    <i class="menu-icon bi bi-cart-fill"></i>
                    <div data-i18n="Règlement des factures">Règlement des factures</div>
                </a>
            </li> -->
            <li id="menu_remise_cheque" class="menu-item">
                <a onclick="appelle_page('remise_cheque', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Effectuer ou modifier une remise de chèque">
                    <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                    <div data-i18n="Vue détaillée">Vue détaillée</div>
                </a>
            </li>
            <li id="menu_edition_cheque" class="menu-item">
                <a onclick="appelle_page('edition_cheque', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Editer simplement un chèque pour un prestataire">
                    <i class="menu-icon bi bi-credit-card-fill"></i>
                    <div data-i18n="Edition de chèque">Edition de chèque</div>
                </a>
            </li>
                </ul>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-check2-square"></i>
                    <div data-i18n="Suivi des chèques">Suivi des chèques</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_cheques_reedites" class="menu-item">
                <a onclick="appelle_page('cheques_reedites', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher un chèque qui a été réédité ou rééditer un chèque">
                    <i class="menu-icon bi bi-arrow-repeat"></i>
                    <div data-i18n="Chèques réédités">Chèques réédités</div>
                </a>
            </li>
            <li id="menu_cheques_en_instance" class="menu-item">
                <a onclick="appelle_page('cheques_en_instance', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Vérifier si un prestataire a un chèque en instance">
                    <i class="menu-icon bi bi-check-circle-fill"></i>
                    <div data-i18n="Chèques en instance">Chèques en instance</div>
                </a>
            </li>
            <li id="menu_alerter_prestataire_cheque_disponible" class="menu-item">
                <a onclick="appelle_page('alerter_prestataire_cheque_disponible', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Alerter un prestataire pour la disponibilité d'un chèque">
                    <i class="menu-icon bi bi-star-fill"></i>
                    <div data-i18n="Disponibilité de chèques">Disponibilité de chèques</div>
                </a>
            </li>
            <li id="menu_points_global_des_cheques" class="menu-item">
                <a onclick="appelle_page('points_global_des_cheques', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Point global des chèques">
                    <i class="menu-icon bi bi-check-circle-fill"></i>
                    <div data-i18n="Point glob. chèques">Point glob. chèques</div>
                </a>
            </li>
                </ul>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-folder2-open"></i>
                    <div data-i18n="Mandats et documents">Mandats et documents</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_procuration" class="menu-item">
                <a onclick="appelle_page('procuration', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des procurations">
                    <i class="menu-icon bi bi-people-fill"></i>
                    <div data-i18n="Mandats autorisés">Mandats autorisés</div>
                </a>
            </li>
            <li id="menu_archiver_document" class="menu-item">
                <a onclick="appelle_page('archiver_document', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Archiver un document">
                    <i class="menu-icon bi bi-square-fill"></i>
                    <div data-i18n="Classer un document">Classer un document</div>
                </a>
            </li>
                </ul>
            </li>
            <!-- <li id="menu_type_rangement" class="menu-item">
                <a onclick="appelle_page('type_rangement', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Scanner ou imprimer une attestation de non redevance">
                    <div data-i18n="Attestation de dispense">Attestation de dispense</div>
                    <i class="menu-icon bi bi-arrow-right-circle-fill"></i>
                </a>
            </li>
            <li id="menu_type_rangement" class="menu-item">
                <a onclick="appelle_page('type_rangement', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des procurations">
                    <div data-i18n="Mandats autorisés">Mandats autorisés</div>
                    <i class="menu-icon bi bi-arrow-right-circle-fill"></i>
                </a>
            </li> -->
            <!-- <li id="menu_type_rangement" class="menu-item">
                <a onclick="appelle_page('type_rangement', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Gestion des banques">
                    <i class="menu-icon bi bi-plus-circle-fill"></i>
                    <div data-i18n="Institutions bancaires">Institutions bancaires</div>
                </a>
            </li> -->
            @endif

            <!-- SIEGE (COMMERCIAUX) -->
            @if(session()->get('userdata')['user_profil'] == '8')
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">POLE COMMERCIAL</span>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-people-fill"></i>
                    <div data-i18n="Suivi commercial">Suivi commercial</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_situation_prelevements" class="menu-item">
                <a onclick="appelle_page('situation_prelevements', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Voir la situation de prÃ©lÃ¨vement d'un assurÃ©">
                    <div data-i18n="Situation/PrÃ©lÃ¨vements">Situation/PrÃ©lÃ¨vements</div>
                </a>
            </li>
            <li id="menu_rechercher_assure" class="menu-item">
                <a onclick="appelle_page('rechercher_assure', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher un assurÃ©">
                    <i class="menu-icon bi bi-person-fill"></i>
                    <div data-i18n="Rechercher un assurÃ©">Rechercher un assurÃ©</div>
                </a>
            </li>
                </ul>
            </li>
            @endif

            <!-- SIEGE (ARCHIVE) -->
            @if(session()->get('userdata')['user_profil'] == '9')
            <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">CENTRE DOCUMENTAIRE</span>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-archive-fill"></i>
                    <div data-i18n="Gestion documentaire">Gestion documentaire</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_archiver_document" class="menu-item">
                <a onclick="appelle_page('archiver_document', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Archiver un document">
                    <i class="menu-icon bi bi-square-fill"></i>
                    <div data-i18n="Classer un document">Classer un document</div>
                </a>
            </li>
            <li id="menu_lot_rangement" class="menu-item">
                <a onclick="appelle_page('lot_rangement', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Lot de rangement">
                    <i class="menu-icon bi bi-box-seam-fill"></i>
                    <div data-i18n="Dossier de classement">Dossier de classement</div>
                </a>
            </li>
            <li id="menu_parametres_archivage" class="menu-item">
                <a onclick="appelle_page('parametres_archivage', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="ParamÃƒÂ¨tres d'archivage">
                    <i class="menu-icon bi bi-gear-fill"></i>
                    <div data-i18n="ParamÃ¨tres d'archivage">ParamÃ¨tres d'archivage</div>
                </a>
            </li>
                </ul>
            </li>
            <li class="menu-item">
                <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon bi bi-search"></i>
                    <div data-i18n="Recherche et suivi">Recherche et suivi</div>
                </a>
                <ul class="menu-sub">
            <li id="menu_cheques_reedites" class="menu-item">
                <a onclick="appelle_page('cheques_reedites', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher un chÃ¨que qui a Ã©tÃ© rÃ©Ã©ditÃ© ou rÃ©Ã©diter un chÃ¨que">
                    <i class="menu-icon bi bi-upc-scan"></i>
                    <div data-i18n="ChÃ¨ques rÃ©Ã©ditÃ©s">ChÃ¨ques rÃ©Ã©ditÃ©s</div>
                </a>
            </li>
            <li id="menu_emprunter_document" class="menu-item">
                <a onclick="appelle_page('emprunter_document', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Emprunt de document">
                    <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                    <div data-i18n="Prêter un document">Prêter un document</div>
                </a>
            </li>
            <li id="menu_rechercher_assure" class="menu-item">
                <a onclick="appelle_page('rechercher_assure', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rechercher un assurÃ©">
                    <i class="menu-icon bi bi-person-fill"></i>
                    <div data-i18n="Rechercher un assurÃ©">Rechercher un assurÃ©</div>
                </a>
            </li>
                </ul>
            </li>
            @endif

            @if(session()->get('userdata')['user_name'] == 'kanga1')
            {{-- <li id="menu_distribution_bons" class="menu-item">
                <a onclick="appelle_page('distribution_bon', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Distribution des bons">
                    <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                    <div data-i18n="Répartition des supports">Répartition des supports</div>
                </a>
            </li> --}}
            <li id="menu_distribution_bons" class="menu-item">
                <a onclick="appelle_page('calculer_majoration', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Calcul de majoration">
                    <i class="menu-icon bi bi-file-earmark-text-fill"></i>
                    <div data-i18n="Calcul de pénalité">Calcul de pénalité</div>
                </a>
            </li>
            @endif
            <!-- MAINTENANCE SYSTÃƒË†ME -->
            @if((session()->get('userdata')['user_profil'] == '1')||(session()->get('userdata')['user_profil'] == '7'))
            {{-- <li class="menu-header small text-uppercase">
                <span style="{{$style_menu_entete_menu}}" class="menu-header-text">PILOTAGE TECHNIQUE</span>
            </li>
            <li id="menu_maintenance" class="menu-item">
                <a onclick="openMaintenanceModal()" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Maintenance systÃƒÂ¨me - Vider les caches et nettoyer les connexions">
                    <i class="menu-icon bi bi-tools"></i>
                    <div data-i18n="Maintenance systÃ¨me">Maintenance systÃ¨me</div>
                </a>
            </li> --}}
            @endif

        {{-- @if(session()->get('userdata')['user_profil'] != '18') --}}
        {{-- <li class="menu-item"> --}}
            {{-- <a style="{{$style_menu}}" href="javascript:void(0);" class="menu-link menu-toggle">
              <i class='menu-icon bi bi-folder-fill'></i>
              <div data-i18n="Indicateurs">Indicateurs</div>
            </a> --}}
            {{-- <ul class="menu-sub"> --}}
                {{-- <li id="menu_rapports_et_statistiques" class="menu-item">
                    <a onclick="appelle_page('rapports_et_statistiques', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Visualiser les rapports et les Ã©tats statistiques.">
                        <i class="menu-icon bi bi-printer-fill"></i>
                        <div data-i18n="Analyses et synthèses">Analyses et synthèses</div>
                    </a>
                </li>
                @if(session()->get('userdata')['user_profil'] < '10')
                <li id="menu_liste_globale_assure" class="menu-item">
                    <a onclick="appelle_page('liste_globale_assure', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Etats du comitÃ© scientifique.">
                        <i class="menu-icon bi bi-printer-fill"></i>
                        <div data-i18n="Liste globale des assurÃ©s">Liste globale des assurÃ©s</div>
                    </a>
                </li>
                <li id="menu_liste_reseau_de_soins" class="menu-item">
                    <a onclick="appelle_page('liste_reseau_de_soins', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Etats du rÃ©seau de soins.">
                        <i class="menu-icon bi bi-printer-fill"></i>
                        <div data-i18n="Liste du rÃ©seau de soins">Liste du rÃ©seau de soins</div>
                    </a>
                </li>
                <li id="menu_etats_statistiques" class="menu-item">
                    <a onclick="appelle_page('etats_statistiques', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Etats du comitÃ© scientifique.">
                        <i class="menu-icon bi bi-printer-fill"></i>
                        <div data-i18n="Tableaux statistiques">Tableaux statistiques</div>
                    </a>
                </li>
                <li id="menu_assures_pathologie" class="menu-item">
                    <a onclick="appelle_page('assures_pathologie', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Tirer l'Ã©tat des assurÃ©s ayant une pathologie chronique.">
                        <i class="menu-icon bi bi-printer-fill"></i>
                        <div data-i18n="AssurÃ©s - Pathologies">AssurÃ©s - Pathologies</div>
                    </a>
                </li> --}}
                {{-- <li id="menu_etat_client" class="menu-item">
                    <a onclick="appelle_page('etat_client', '', 'oui')" style="{{$style_menu}}" class="menu-link" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="GÃ©nÃ©rer un rapport d'Ã©tat complet pour un client sÃ©lectionnÃ©">
                        <i class="menu-icon bi bi-file-earmark-text-fill-report"></i>
                        <div data-i18n="Bilan adhérent">Bilan adhérent</div>
                    </a>
                </li> --}}
                 {{-- @endif
            </ul>
        </li>
        @endif
        <li class="menu-header small text-uppercase">
            <span style="{{$style_menu_entete_menu}}" class="menu-header-text">&nbsp;</span>
        </li> --}}
    </ul>
        </div>
</aside>
<script>
/*
 * Section active : quand une entrée du menu est active (page ouverte), le lien
 * « menu-link » de chaque section qui la contient passe aussi en active.
 * Le JS global ne gère que l'entrée elle-même (#menu_xxx), d'où cette synchronisation.
 */
(function () {
    var menu = document.getElementById('layout-menu');
    if (!menu || window.MutationObserver === undefined) return;

    function synchroniser_sections_menu() {
        // Liens de section qui doivent être actifs : ceux des sections parentes d'une entrée active
        var attendus = [];
        menu.querySelectorAll('.menu-sub .menu-item.active').forEach(function (item) {
            var parent = item.parentElement ? item.parentElement.closest('.menu-item') : null;
            while (parent && menu.contains(parent)) {
                var lien = parent.querySelector(':scope > .menu-link.menu-toggle');
                if (lien && attendus.indexOf(lien) === -1) attendus.push(lien);
                parent = parent.parentElement ? parent.parentElement.closest('.menu-item') : null;
            }
        });

        // « Factures prestataires » et « Factures des sociétés » regroupent des pages en onglets : actives si l'une d'elles est ouverte
        [['menu_facturation', 'data-facturation'], ['menu_factures_societes', 'data-factures-societes']].forEach(function (groupe) {
            var entree = document.getElementById(groupe[0]);
            if (!entree) return;
            var onglet_ouvert = !!menu.querySelector('[' + groupe[1] + '].active');
            if (entree.classList.contains('active') !== onglet_ouvert) entree.classList.toggle('active', onglet_ouvert);
            if (onglet_ouvert) {
                var p = entree.parentElement ? entree.parentElement.closest('.menu-item') : null;
                while (p && menu.contains(p)) {
                    var l = p.querySelector(':scope > .menu-link.menu-toggle');
                    if (l && attendus.indexOf(l) === -1) attendus.push(l);
                    p = p.parentElement ? p.parentElement.closest('.menu-item') : null;
                }
            }
        });

        // On ne touche au DOM que si l'état change (sinon l'observateur bouclerait)
        menu.querySelectorAll('.menu-link.menu-toggle.section-active').forEach(function (lien) {
            if (attendus.indexOf(lien) === -1) lien.classList.remove('active', 'section-active');
        });
        attendus.forEach(function (lien) {
            if (!lien.classList.contains('section-active')) lien.classList.add('active', 'section-active');
        });
    }

    // Recalcul à chaque changement de classe dans le menu (clic, appelle_page, retour accueil)
    var minuteur = null;
    new MutationObserver(function () {
        clearTimeout(minuteur);
        minuteur = setTimeout(synchroniser_sections_menu, 0);
    }).observe(menu, { subtree: true, attributes: true, attributeFilter: ['class'] });

    synchroniser_sections_menu();
})();
</script>

<!-- Modal Information sur un bon -->
<div class="modal fade" id="modalInformationBon" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-info-circle-fill" style="font-size: 1.5rem; color: #fff;"></i>
                    <h5 class="modal-title m-0">Information sur un bon</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="numero_bon_recherche" class="form-label">NumÃ©ro du bon</label>
                    <div class="input-group">
                        <input type="text" id="numero_bon_recherche" class="form-control" placeholder="Entrez le numÃ©ro du bon">
                        <button class="btn btn-primary" onclick="rechercher_information_bon()">
                            <i class="bi bi-search me-1"></i>Rechercher
                        </button>
                    </div>
                </div>
                <div id="resultat_information_bon" style="display: none;">
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <tbody id="details_bon"></tbody>
                        </table>
                    </div>
                </div>
                <div id="message_erreur_bon" class="alert alert-danger" style="display: none;"></div>
                <div id="chargement_bon" class="text-center" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Recherche en cours...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
<style>
    #modalInformationBon .modal-header{
        border-bottom: 0;
        background: linear-gradient(90deg, #0ea5e9, #2563eb);
        color: #fff;
    }
    #modalInformationBon .modal-title{ font-weight: 600; letter-spacing: .2px; }
    #modalInformationBon .form-label{ font-size: .9rem; color: #073460; font-weight: 600; }
    #modalInformationBon .table{ margin-bottom: 0; }
    #modalInformationBon .table th{ background: #e9f2ff; color: #073460; font-weight: 600; width: 35%; }
    #modalInformationBon .table td{ color: #1f2d3d; }
    #modalInformationBon .btn-close-white{ filter: brightness(0) invert(1); }
</style>
<div class="modal fade" id="modalPharmaciesGardes" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('thm/img/logoweb.png') }}" alt="Logo" style="height:28px;border-radius:4px">
                    <h5 class="modal-title m-0">Pharmacies de garde</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-2">

                    <div class="col-sm-3" style="width: 200px;">
                        <label class="form-label mb-1">Commune</label>
                        <select id="pg_commune" class="form-select"><option value="">Toutes</option></select>
                    </div>
                    <div class="col-sm-3 d-flex align-items-end">
                        <div class="input-group" style="width:100%">
                            <select id="pg_search_field" class="form-select form-select-sm" style="width:140px;border-top-right-radius:0;border-bottom-right-radius:0">
                                <option value="all">Tous</option>
                                <option value="pharmacie">Pharmacie</option>
                                <option value="medecin">MÃ©decin</option>
                                <option value="telephone">TÃ©lÃ©phone</option>
                                <option value="quartier">Quartier</option>
                                <option value="commune">Commune</option>
                            </select>
                            <input type="text" id="pg_search" class="form-control form-control-sm" placeholder="Rechercher..." style="border-top-left-radius:0;border-bottom-left-radius:0">
                        </div>
                    </div>
                    <div class="col-sm-3" style="width: 200px;">
                        <label class="form-label mb-1">Quartier</label>
                        <input list="pg_quartiers" id="pg_quartier" class="form-control" placeholder="Quartier...">
                        <datalist id="pg_quartiers"></datalist>
                    </div>
                    <div class="col-sm-3" style="width: 220px;">
                        <label class="form-label mb-1">Semaine</label>
                        <select id="pg_semaine" class="form-select">
                            <option value="">Toutes</option>
                        </select>
                    </div>
                    <div class="col-sm-3 d-flex align-items-end">
                        <button class="btn btn-secondary me-2" onclick="charger_pharmacies_gardes()">Filtrer</button>
                        <button class="btn btn-outline-secondary" onclick="reinit_pharmacies_gardes()">RÃ©initialiser</button>
                    </div>

                </div>
                <div class="table-responsive" style="max-height: 60vh;">
                    <table class="table table-sm table-striped align-middle mb-0" id="tablePharmaciesGardes">
                        <thead>
                            <tr>
                                <th>Commune</th>
                                <th>Quartier</th>
                                <th>TÃ©lÃ©phones</th>
                                <th>Pharmacie</th>
                                <th>MÃ©decin</th>
                                <th>NumÃ©ro</th>
                                <th>ConventionnÃ©</th>
                                <th>Semaine</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="imprimer_pharmacies_gardes()"><i class="ti ti-printer me-1"></i> Imprimer</button>
                <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
 </div>
<style>
    /* Styles professionnels pour le modal Pharmacies de garde */
    #modalPharmaciesGardes .modal-header{
        border-bottom: 0;
        background: linear-gradient(90deg, #0d6efd, #5bccf6);
        color: #fff;
    }
    #modalPharmaciesGardes .modal-title{ font-weight: 600; letter-spacing: .2px; }
    #modalPharmaciesGardes .form-label{ font-size: .8rem; color: #073460; font-weight: 600; }
    #modalPharmaciesGardes .form-select, #modalPharmaciesGardes .form-control{ border-radius: .5rem; }
    #modalPharmaciesGardes .table-responsive{ border: 1px solid #e9ecef; border-radius: .75rem; overflow: auto; box-shadow: 0 2px 6px rgba(0,0,0,.06); }
    #modalPharmaciesGardes table{ min-width: 900px; }
    #modalPharmaciesGardes thead th{
        position: sticky; top: 0; z-index: 2;
        background: #e9f2ff; color: #073460; text-transform: uppercase; font-size: .75rem; letter-spacing: .3px; border-bottom: 2px solid #cfe2ff;
    }
    #modalPharmaciesGardes tbody tr:nth-child(even){ background: #f8fbff; }
    #modalPharmaciesGardes tbody td{ font-size: .86rem; }
    #modalPharmaciesGardes .badge{ border-radius: 999px; padding: .35rem .6rem; font-weight: 600; }
    #modalPharmaciesGardes .badge-success{ background-color: #28a745; color: white; }
    #modalPharmaciesGardes .badge-danger{ background-color: #dc3545; color: white; }
    #modalPharmaciesGardes .modal-footer{ border-top: 0; }
    #modalPharmaciesGardes .btn-primary{ background-color: #0d6efd; border-color: #0d6efd; }
    #modalPharmaciesGardes .btn-primary:hover{ background-color: #0b5ed7; }
    #modalPharmaciesGardes .btn-secondary{ background-color: #6c757d; border-color: #6c757d; }
    @media (max-width: 576px){
        #modalPharmaciesGardes .form-label{ display: none; }
    }
</style>
<script>
window.__pgConventionneesOnly = false;

function ouvrir_modal_pharmacies_gardes(){
    window.__pgConventionneesOnly = false;
    try{ if(window.bootstrap === undefined){ console.warn('Bootstrap JS non chargÃ©'); } }catch(e){}
    const modalEl = document.getElementById('modalPharmaciesGardes');
    if(!modalEl) return;
    const titleEl = modalEl.querySelector('.modal-title');
    if(titleEl){ titleEl.textContent = 'Pharmacies de garde'; }
    const modal = window.bootstrap ? new window.bootstrap.Modal(modalEl) : null;
    charger_select_communes();
    charger_pharmacies_gardes();
    if(modal){ modal.show(); } else { modalEl.style.display='block'; }
}

function ouvrir_modal_pharmacies_gardes_conventionnees(){
    window.__pgConventionneesOnly = true;
    try{ if(window.bootstrap === undefined){ console.warn('Bootstrap JS non chargÃ©'); } }catch(e){}
    const modalEl = document.getElementById('modalPharmaciesGardes');
    if(!modalEl) return;
    const titleEl = modalEl.querySelector('.modal-title');
    if(titleEl){ titleEl.textContent = 'Pharmacies de gardes conventionnees'; }
    const modal = window.bootstrap ? new window.bootstrap.Modal(modalEl) : null;
    charger_select_communes();
    charger_pharmacies_gardes();
    if(modal){ modal.show(); } else { modalEl.style.display='block'; }
}

async function charger_select_communes(){
    const el = document.getElementById('pg_commune');
    if(!el) return;
    try{
        // RÃ©cupÃ¨re les lignes via l'API JSON et extrait les communes distinctes
        const res = await fetch('{{ url('pharmacies-gardes') }}', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
        const json = await res.json();
        if(!json.success){ return; }
        let rows = json.data || [];
        if(window.__pgConventionneesOnly){
            rows = rows.filter(r => !!r.est_conventionnee);
        }
        const set = new Set();
        rows.forEach(r=>{
            let c = r.commune || '';
            if(!c && r.raw_entry){
                try{ const raw = (typeof r.raw_entry === 'string') ? JSON.parse(r.raw_entry) : r.raw_entry; c = raw.commune || raw.adresse_base || raw.adresse || ''; }catch(e){}
            }
            if(c) set.add(String(c).trim());
        });
        const opts = ['<option value="">Toutes</option>'];
        Array.from(set).sort().forEach(val=>{
            opts.push('<option value="'+String(val).replace(/"/g,'&quot;')+'">'+String(val).replace(/&/g,'&amp;').replace(/</g,'&lt;')+'</option>');
        });
        el.innerHTML = opts.join('');
    }catch(e){ console.error(e); }
}
function formatMoisLettres(val){
    if(!val) return '';
    const p = (val+'').split('-');
    if(p.length < 2) return val;
    const y = p[0];
    const m = parseInt(p[1],10);
    const mois = ['Janvier','FÃ©vrier','Mars','Avril','Mai','Juin','Juillet','AoÃ»t','Septembre','Octobre','Novembre','DÃ©cembre'];
    if(!m || m<1 || m>12) return val;
    return mois[m-1] + ' ' + y;
}
function escapeHtml(str){
    return String(str)
        .replace(/&/g,'&amp;')
        .replace(/</g,'&lt;')
        .replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;')
        .replace(/'/g,'&#039;');
}
function formatAdressePretty(r){
    let raw = r.raw_entry || {};
    if (typeof raw === 'string') { try { raw = JSON.parse(raw); } catch(e) { raw = {}; } }
    const base = raw.adresse_base || raw.adresse || '';
    let labels = Array.isArray(raw.secteurs_labels) ? raw.secteurs_labels.slice(0) : [];
    if ((!labels || labels.length === 0) && Array.isArray(raw.secteurs)) {
        labels = raw.secteurs.map(n=> 'Secteur ' + n);
    }
    let html = '';
    if (base) html += '<div>'+escapeHtml(base)+'</div>';
    if (labels && labels.length){
        labels.forEach(l=>{
            html += '<div>â€¢ <strong>'+escapeHtml(l)+'</strong></div>';
        });
    }
    return html || '&nbsp;';
}
async function charger_pharmacies_gardes(){
    const params = new URLSearchParams();
    const mois = document.getElementById('pg_mois')?.value || '';
    const date = document.getElementById('pg_date')?.value || '';
    const conv = window.__pgConventionneesOnly ? '1' : (document.getElementById('pg_conventionnee')?.value || '');
    const commune = (document.getElementById('pg_commune')?.value || '').trim();
    const q = (document.getElementById('pg_search')?.value || '').trim().toLowerCase();
    const searchField = (document.getElementById('pg_search_field')?.value || 'all');
    const quartierParam = (document.getElementById('pg_quartier')?.value || '').trim();
    const semaineParam = (document.getElementById('pg_semaine')?.value || '').trim();
    if(mois) params.append('mois', mois);
    if(date) params.append('date', date);
    if(conv !== '') params.append('conventionnee', conv);
    if(commune) params.append('commune', commune);
    if(q) params.append('search', q);
    if(searchField && searchField !== 'all') params.append('search_field', searchField);
    if(quartierParam) params.append('quartier', quartierParam);
    if(semaineParam) params.append('semaine', semaineParam);
    const url = '{{ url('pharmacies-gardes') }}' + (params.toString() ? ('?' + params.toString()) : '');
    const tbody = document.querySelector('#tablePharmaciesGardes tbody');
    if(!tbody){ console.warn('tablePharmaciesGardes tbody introuvable'); return; }
    tbody.innerHTML = '<tr><td colspan="8">Chargement en cours...</td></tr>';
    try{
        const res = await fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
        const json = await res.json();
        if(!json.success){ throw new Error('Chargement Ã©chouÃ©'); }
        let rows = json.data || [];
        if(window.__pgConventionneesOnly){
            rows = rows.filter(r => !!r.est_conventionnee);
        }
        // Filtre local par semaine sÃ©lectionnÃ©e (format clÃ©: debut|fin)
        if(semaineParam){
            try{
                rows = rows.filter(r=>{
                    let re = r.raw_entry || {};
                    if (typeof re === 'string') { try { re = JSON.parse(re); } catch(e) { re = {}; } }
                    const sd = r.semaine_debut || re.semaine_debut || '';
                    const sf = r.semaine_fin || re.semaine_fin || '';
                    const key = (sd || '') + '|' + (sf || '');
                    return key === semaineParam;
                });
            }catch(e){ console.warn('Erreur filtrage semaine local', e); }
        }
        // Filtre local par mot-clÃ© (nom, adresse, secteurs, tÃ©lÃ©phones, mois)
        const normalizeForSearch = (str)=> (str || '').toString().normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
        const needle = normalizeForSearch(q);
        if (needle) {
            rows = rows.filter(r=>{
                let raw = r.raw_entry || {};
                if (typeof raw === 'string') { try { raw = JSON.parse(raw); } catch(e) { raw = {}; } }
                const getFieldValue = (field)=>{
                    switch(field){
                        case 'pharmacie': return (r.pharmacie || r.raw_nompharmacie || raw.pharmacie || '');
                        case 'medecin': return (r.medecin || raw.medecin || '');
                        case 'telephone': return (Array.isArray(raw.telephones) ? raw.telephones.join(' ') : (Array.isArray(raw.telephone) ? raw.telephone.join(' ') : (r.telephones || raw.contact || '')));
                        case 'quartier': return (r.quartier || raw.quartier || raw.quartier_libre || '');
                        case 'commune': return (r.commune || raw.commune || raw.ville || '');
                        default:
                            const parts = [];
                            if (r.nompresta) parts.push(r.nompresta);
                            if (r.raw_nompharmacie) parts.push(r.raw_nompharmacie);
                            const base = raw.adresse_base || raw.adresse || '';
                            if (base) parts.push(base);
                            if (Array.isArray(raw.secteurs_labels)) parts.push(raw.secteurs_labels.join(' '));
                            if (Array.isArray(raw.secteurs)) parts.push(raw.secteurs.join(' '));
                            if (Array.isArray(raw.telephones)) parts.push(raw.telephones.join(' '));
                            if (r.mois_garde) parts.push(formatMoisLettres(r.mois_garde));
                            return parts.join(' ');
                    }
                };
                const hay = normalizeForSearch(getFieldValue(searchField));
                return hay.includes(needle);
            });
        }
        // expose last rows globally for printing weekly title and grouping
        window.__lastPharmaciesGardesRows = rows;
        if(rows.length === 0){
            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">Aucune donnÃ©e</td></tr>';
            return;
        }
        // populate quartier datalist and semaine select from rows
        try{
            const quartiersSet = new Set();
            const weeksMap = new Map();
            rows.forEach(r=>{
                let re = r.raw_entry || {};
                if (typeof re === 'string') { try { re = JSON.parse(re); } catch(e) { re = {}; } }
                // prefer top-level stored quartier if present
                if (r.quartier) {
                    quartiersSet.add(r.quartier);
                } else if (re.quartier) {
                    quartiersSet.add(re.quartier);
                } else if (re.quartier_libre) {
                    quartiersSet.add(re.quartier_libre);
                }
                const sd = r.semaine_debut || re.semaine_debut || '';
                const sf = r.semaine_fin || re.semaine_fin || '';
                const key = sd + '|' + sf;
                if (sd || sf){
                    const label = (r.semaine_titre || re.semaine_titre) || makeWeeklyTitleFromDates(sd, sf);
                    if(!weeksMap.has(key)) weeksMap.set(key, label);
                }
            });
            const listEl = document.getElementById('pg_quartiers');
            if(listEl){
                const opts = Array.from(quartiersSet).map(q=>'<option value="'+String(q).replace(/"/g,'&quot;')+'"></option>');
                listEl.innerHTML = opts.join('');
            }
            const sel = document.getElementById('pg_semaine');
            if(sel){
                const cur = sel.value || '';
                sel.innerHTML = '<option value="">Toutes</option>' + Array.from(weeksMap.entries()).map(([k,v])=> '<option value="'+k+'">'+escapeHtml(v)+'</option>').join('');
                if(cur) sel.value = cur;
            }
        }catch(e){ console.warn('Erreur peuplage quartiers/semaine', e); }
        const groups = {};
        const getWeeklyTitle = (r)=>{
            let re = r.raw_entry || {};
            if (typeof re === 'string') {
                try { re = JSON.parse(re); } catch(e) { re = {}; }
            }
            if (re.semaine_titre) return re.semaine_titre;
            if (re.semaine_debut || re.semaine_fin) return makeWeeklyTitleFromDates(re.semaine_debut, re.semaine_fin);
            return 'PÃ‰RIODE NON DÃ‰FINIE';
        };
        const getWeeklyStart = (r)=>{
            let re = r.raw_entry || {};
            if (typeof re === 'string') { try { re = JSON.parse(re); } catch(e) { re = {}; } }
            return re.semaine_debut || re.semaine_fin || '';
        };
        rows.forEach(r=>{
            const key = getWeeklyTitle(r);
            const start = getWeeklyStart(r);
            if(!groups[key]) groups[key] = { rows: [], start: start };
            if (start && (!groups[key].start || start < groups[key].start)) groups[key].start = start;
            groups[key].rows.push(r);
        });
        const cols = 8; // Commune, Quartier, TÃ©lÃ©phones, Pharmacie, MÃ©decin, NumÃ©ro, ConventionnÃ©, Semaine
        const renderRow = (r)=>{
            let re = r.raw_entry || {};
            if (typeof re === 'string') { try { re = JSON.parse(re); } catch(e) { re = {}; } }
            const commune = r.commune || re.commune || re.ville || '';
            const quartier = r.quartier || re.quartier || re.quartier_libre || '';
            const tel = Array.isArray(re.telephones) ? re.telephones.join(', ') : (Array.isArray(re.telephone) ? re.telephone.join(', ') : (r.telephones || ''));
            const pharmacie = r.pharmacie || re.pharmacie || r.raw_nompharmacie || '';
            const medecin = r.medecin || re.medecin || '';
            const numero = r.numero || re.numero || re.numero_garde || '';
            const estConventionne = r.est_conventionnee ? 1 : 0;
            const badgeClass = estConventionne ? 'badge-success' : 'badge-danger';
            const badgeText = estConventionne ? 'Oui' : 'Non';
            const sd = r.semaine_debut || re.semaine_debut || '';
            const sf = r.semaine_fin || re.semaine_fin || '';
            const semaineTitre = r.semaine_titre || re.semaine_titre || (sd||sf ? makeWeeklyTitleFromDates(sd, sf) : '');
            return '<tr>'
                + '<td>' + escapeHtml(commune) + '</td>'
                + '<td>' + escapeHtml(quartier) + '</td>'
                + '<td>' + escapeHtml(tel) + '</td>'
                + '<td>' + escapeHtml(pharmacie) + '</td>'
                + '<td>' + escapeHtml(medecin) + '</td>'
                + '<td>' + escapeHtml(numero) + '</td>'
                + '<td><span class="badge ' + badgeClass + '">' + badgeText + '</span></td>'
                + '<td>' + escapeHtml(semaineTitre) + '</td>'
                + '</tr>';
        };
        const parts = [];
        Object.keys(groups)
            .sort((a,b)=>{
                const sa = groups[a].start || '';
                const sb = groups[b].start || '';
                if (sa === sb) return a.localeCompare(b);
                return sa < sb ? -1 : 1;
            })
            .forEach((title)=>{
                parts.push('<tr><td colspan="'+cols+'" style="background:#073460;color:#black;font-weight:700;letter-spacing:.3px">'+escapeHtml(title)+'</td></tr>');
                parts.push(groups[title].rows.map(renderRow).join(''));
            });
        tbody.innerHTML = parts.join('');
    }catch(err){
        console.error(err);
        tbody.innerHTML = '<tr><td colspan="8" class="text-danger">Erreur de chargement</td></tr>';
    }
}
function reinit_pharmacies_gardes(){
    if(document.getElementById('pg_mois')) document.getElementById('pg_mois').value = '';
    if(document.getElementById('pg_date')) document.getElementById('pg_date').value = '';
    if(document.getElementById('pg_conventionnee')) document.getElementById('pg_conventionnee').value = '';
    if(document.getElementById('pg_commune')) document.getElementById('pg_commune').value = '';
    if(document.getElementById('pg_search')) document.getElementById('pg_search').value = '';
    charger_pharmacies_gardes();
}
function makeWeeklyTitleFromDates(debut, fin){
    const jours = ['DIMANCHE','LUNDI','MARDI','MERCREDI','JEUDI','VENDREDI','SAMEDI'];
    const mois = ['JANVIER','FÃ‰VRIER','MARS','AVRIL','MAI','JUIN','JUILLET','AOÃ›T','SEPTEMBRE','OCTOBRE','NOVEMBRE','DÃ‰CEMBRE'];
    const d1 = debut ? new Date(debut) : (fin ? new Date(fin) : null);
    const d2 = fin ? new Date(fin) : d1;
    if(!d1 || !d2) return '';
    const fmt = (d)=> jours[d.getDay()]+' '+String(d.getDate()).padStart(2,'0')+' '+mois[d.getMonth()]+' '+d.getFullYear();
    return 'SEMAINE DU '+fmt(d1)+' AU '+fmt(d2);
}
function imprimer_pharmacies_gardes(){
    const table = document.getElementById('tablePharmaciesGardes');
    if(!table){ return; }
    const cloned = table.cloneNode(true);
    cloned.className = '';
    const titre = window.__pgConventionneesOnly ? 'Pharmacies de garde conventionnees' : 'Pharmacies de garde';
    const moisRaw = document.getElementById('pg_mois')?.value || '';
    const mois = moisRaw ? formatMoisLettres(moisRaw) : 'Tous';
    const date = document.getElementById('pg_date')?.value || 'Toutes';
    const convVal = window.__pgConventionneesOnly ? '1' : (document.getElementById('pg_conventionnee')?.value || '');
    const conv = convVal === '' ? 'Toutes' : (convVal === '1' ? 'Oui' : 'Non');
    const w = window.open('', '_blank');
    if(!w){ return; }
    const logoUrl = "{{ asset('thm/img/logoweb.png') }}";
    const now = new Date();
    const gen = now.toLocaleDateString() + ' ' + now.toLocaleTimeString();
    const styles = '\n'
        + '        *{box-sizing:border-box}\n'
        + '        body{font-family:Arial,Helvetica,sans-serif;color:#1f2d3d;margin:24px}\n'
        + '        .header{display:flex;align-items:center;gap:16px;margin-bottom:16px;padding:12px 16px;border-radius:8px;background:linear-gradient(90deg,#0d6efd,#5bccf6);color:#fff}\n'
        + '        .brand{display:flex;align-items:center;gap:12px}\n'
        + '        .brand img{height:40px;border-radius:4px}\n'
        + '        .brand h1{font-size:20px;margin:0}\n'
        + '        .meta{opacity:.9;font-size:12px}\n'
        + '        .table-wrap{border:1px solid #e9ecef;border-radius:12px;overflow:hidden}\n'
        + '        table{width:100%;border-collapse:collapse}\n'
        + '        th,td{border:1px solid #dee2e6;padding:10px 12px;font-size:13px}\n'
        + '        th{background:#e9f2ff;color:#073460;text-align:left;text-transform:uppercase;font-size:12px;letter-spacing:.3px;border-bottom:2px solid #cfe2ff}\n'
        + '        tbody tr:nth-child(even){background:#f8fbff}\n'
        + '        .badge{display:inline-block;border-radius:999px;padding:.35rem .6rem;font-weight:600;font-size:11px;color:#fff}\n'
        + '        .bg-success{background:#28a745}\n'
        + '        .bg-danger{background:#dc3545}\n'
        + '        .footer{margin-top:16px;display:flex;justify-content:space-between;color:#6c757d;font-size:11px}\n'
        + '        @media print{@page{size:A4;margin:16mm} body{margin:0} .footer{position:fixed;bottom:8mm;left:16mm;right:16mm}}\n';
    w.document.write('<!DOCTYPE html><html><head><title>'+titre+'</title><meta charset="utf-8">\n<style>'+styles+'</style></head><body>');
    // Compute weekly range title if present in first row raw_entry
    let titreSecondaire = 'Mois: <strong>'+mois+'</strong> Â· Date: <strong>'+date+'</strong> Â· ConventionnÃ©e: <strong>'+conv+'</strong>';
    try{
        const rows = window.__lastPharmaciesGardesRows || [];
        // If multiple distinct weeks, keep generic subtitle; else show the unique week title
        const titles = new Set();
        rows.forEach(r=>{
            let re = r.raw_entry || {};
            if (typeof re === 'string') { try { re = JSON.parse(re); } catch(e) { re = {}; } }
            if (re.semaine_titre) titles.add(re.semaine_titre);
            else if (re.semaine_debut || re.semaine_fin) titles.add(makeWeeklyTitleFromDates(re.semaine_debut, re.semaine_fin));
        });
        if (titles.size === 1) {
            titreSecondaire = Array.from(titles)[0];
        } else if (titles.size > 1) {
            titreSecondaire = 'DÃ©coupage par semaines';
        }
    }catch(e){}
    w.document.write('<div class="header">'
        + '<div class="brand">'
        + '<img src="'+logoUrl+'" alt="Logo">'
        + '<div>'
        + '<h1>'+titre+'</h1>'
        + '<div class="meta">'+titreSecondaire+'</div>'
        + '</div>'
        + '</div>'
        + '</div>');
    // Build grouped content for print
    const rows = (window.__lastPharmaciesGardesRows || []);
    const groups = {};
    const getWeeklyTitle = (r)=>{
        let re = r.raw_entry || {};
        if (typeof re === 'string') { try { re = JSON.parse(re); } catch(e) { re = {}; } }
        if (r.semaine_titre) return r.semaine_titre;
        if (re.semaine_titre) return re.semaine_titre;
        const sd = r.semaine_debut || re.semaine_debut || null;
        const sf = r.semaine_fin || re.semaine_fin || null;
        if (sd || sf) return makeWeeklyTitleFromDates(sd, sf);
        return 'PÃ‰RIODE NON DÃ‰FINIE';
    };
    const getWeeklyStart = (r)=>{
        let re = r.raw_entry || {};
        if (typeof re === 'string') { try { re = JSON.parse(re); } catch(e) { re = {}; } }
        return r.semaine_debut || re.semaine_debut || r.semaine_fin || re.semaine_fin || '';
    };
    rows.forEach(r=>{
        const key = getWeeklyTitle(r);
        const start = getWeeklyStart(r);
        if(!groups[key]) groups[key] = { rows: [], start: start };
        if (start && (!groups[key].start || start < groups[key].start)) groups[key].start = start;
        groups[key].rows.push(r);
    });
    const renderRow = (r)=>{
        let re = r.raw_entry || {};
        if (typeof re === 'string') { try { re = JSON.parse(re); } catch(e) { re = {}; } }
        const commune = r.commune || re.commune || re.ville || '';
        const quartier = r.quartier || re.quartier || re.quartier_libre || '';
        const tel = Array.isArray(re.telephones) ? re.telephones.join(', ') : (Array.isArray(re.telephone) ? re.telephone.join(', ') : (r.telephones || ''));
        const pharmacie = r.pharmacie || re.pharmacie || r.raw_nompharmacie || '';
        const medecin = r.medecin || re.medecin || '';
        const numero = r.numero || re.numero || re.numero_garde || '';
        const estConventionne = r.est_conventionnee ? 1 : 0;
        const badgeClass = estConventionne ? 'bg-success' : 'bg-danger';
        const badgeText = estConventionne ? 'Oui' : 'Non';
        const sd = r.semaine_debut || re.semaine_debut || null;
        const sf = r.semaine_fin || re.semaine_fin || null;
        const semaineTitreSimple = r.semaine_titre || re.semaine_titre || (sd||sf ? makeWeeklyTitleFromDates(sd, sf) : '');
        return '<tr>'
            + '<td>' + escapeHtml(commune) + '</td>'
            + '<td>' + escapeHtml(quartier) + '</td>'
            + '<td>' + escapeHtml(tel) + '</td>'
            + '<td>' + escapeHtml(pharmacie) + '</td>'
            + '<td>' + escapeHtml(medecin) + '</td>'
            + '<td>' + escapeHtml(numero) + '</td>'
            + '<td><span class="badge ' + badgeClass + '">' + badgeText + '</span></td>'
            + '<td>' + escapeHtml(semaineTitreSimple) + '</td>'
            + '</tr>';
    };
    const tableHead = '<thead><tr><th>Commune</th><th>Quartier</th><th>TÃ©lÃ©phones</th><th>Pharmacie</th><th>MÃ©decin</th><th>NumÃ©ro</th><th>ConventionnÃ©</th><th>Semaine</th></tr></thead>';
    const groupHtml = Object.keys(groups)
        .sort((a,b)=>{
            const sa = groups[a].start || '';
            const sb = groups[b].start || '';
            if (sa === sb) return a.localeCompare(b);
            return sa < sb ? -1 : 1;
        })
        .map(title => {
            const body = groups[title].rows.map(renderRow).join('');
            return '<h3 style="color:#073460;margin:18px 0 8px 0">'+title+'</h3>'
                + '<div class="table-wrap"><table>'+tableHead+'<tbody>'+body+'</tbody></table></div>';
        }).join('');
    w.document.write(groupHtml);
    w.document.write('<div class="footer"></div>');
    w.document.write('</body></html>');
    w.document.close();
    w.focus();
    w.print();
}
</script>
<script>
(function(){
    function debounce(fn, wait){ let t; return function(...args){ clearTimeout(t); t = setTimeout(()=>fn.apply(this,args), wait); }; }
    function initPgSearch(){
        const el = document.getElementById('pg_search');
        if(!el) return;
        el.addEventListener('keydown', function(e){ if(e.key === 'Enter'){ e.preventDefault(); try{ charger_pharmacies_gardes(); }catch(ex){ console.error(ex); } } });
        el.addEventListener('input', debounce(function(){ try{ charger_pharmacies_gardes(); }catch(ex){ console.error(ex); } }, 350));
        const fld = document.getElementById('pg_search_field');
        if(fld){ fld.addEventListener('change', function(){ try{ charger_pharmacies_gardes(); }catch(e){ console.error(e); } }); }
    }
    if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initPgSearch); else initPgSearch();
})();
</script>
<div class="modal fade" id="modalPrestataires" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('thm/img/logoweb.png') }}" alt="Logo" style="height:28px;border-radius:4px">
                    <h5 class="modal-title m-0">Réseau partenaires</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- Les filtres manuels sont retirÃƒÂ©s au profit de DataTables (recherche et pagination intÃƒÂ©grÃƒÂ©es) --}}
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <label for="filterTypePrestataire" class="form-label mb-0" style="font-size:12px;">Type</label>
                    <select id="filterTypePrestataire" class="form-select form-select-sm" style="width:160px;">
                        <option value="">Tous</option>
                        <option value="pharmacie">Pharmacie</option>
                        <option value="clinique">Clinique</option>
                    </select>

                    <label for="filterCommune" class="form-label mb-0" style="font-size:12px;">Commune</label>
                    <select id="filterCommune" class="form-select form-select-sm" style="width:190px;">
                        <option value="">Toutes</option>
                    </select>

                    <label for="filterInformatise" class="form-label mb-0" style="font-size:12px;">InformatisÃƒÂ©</label>
                    <select id="filterInformatise" class="form-select form-select-sm" style="width:160px;">
                        <option value="">Tous</option>
                        <option value="1">Oui</option>
                        <option value="0">Non</option>
                    </select>
                </div>
                <div class="table-responsive" style="max-height: 60vh;">
                    <table class="table table-sm table-striped align-middle mb-0" id="tablePrestataires">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Ville</th>
                                <th>Commune</th>
                                <th>Contact</th>
                                <th>InformatisÃƒÂ©</th>
                                {{-- <th>Email</th> --}}
                                <th>Actif</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="imprimer_prestataires()"><i class="ti ti-printer me-1"></i> Imprimer</button>
                <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalPrestataireCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouveau prestataire</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label">Nom</label>
                    <input type="text" id="cr_nompresta" class="form-control" />
                </div>
                <div class="mb-2">
                    <label class="form-label">LibellÃƒÂ© chÃƒÂ¨que</label>
                    <input type="text" id="cr_libelcheq" class="form-control" />
                </div>
                <div class="mb-2">
                    <label class="form-label">Adresse</label>
                    <input type="text" id="cr_adresse" class="form-control" />
                </div>
                <div class="row g-2">
                    <div class="col">
                        <label class="form-label">Ville</label>
                        <input type="text" id="cr_ville" class="form-control" />
                    </div>
                    <div class="col">
                        <label class="form-label">Commune</label>
                        <input type="text" id="cr_commune" class="form-control" />
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col">
                        <label class="form-label">TÃƒÂ©lÃƒÂ©phone</label>
                        <input type="text" id="cr_tel" class="form-control" />
                    </div>
                    <div class="col">
                        <label class="form-label">Email</label>
                        <input type="email" id="cr_email" class="form-control" />
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="creer_prestataire()">Enregistrer</button>
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
            </div>
        </div>
    </div>
</div>
<style>
    #modalPrestataires thead th{ position: sticky; top: 0; background: #e9f2ff; z-index: 1; }
    #modalPrestataires .modal-header{ background: linear-gradient(90deg, #0d6efd, #5bccf6); color: #fff; }
    #modalPrestataires .modal-title{ font-weight: 600; }
</style>
<div class="modal fade" id="modalMedecins" tabindex="-1" aria-labelledby="modalMedecinsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content modal-medecins-vue">
            <div class="modal-header modal-medecins-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="medecins-icon"><i class="bi bi-file-earmark-person"></i></span>
                    <h5 class="modal-title" id="modalMedecinsLabel">Ajouter des mÃ©decins</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="medecins-card">
                    <label for="medecinsCsvFile" class="form-label medecins-label">Fichier CSV des mÃ©decins</label>
                    <input type="file" class="form-control medecins-input" id="medecinsCsvFile" accept=".csv">
                    <div class="form-text medecins-help">Format attendu: Nom du mÃ©decin; SpÃ©cialitÃ©; NumÃ©ro d'ordre; Contact.</div>
                </div>

                <div id="medecinsUploadStatus" class="alert d-none mt-3" role="alert"></div>
            </div>
            <div class="modal-footer medecins-footer">
                <button type="button" class="btn btn-outline-secondary btn-rounded" data-bs-dismiss="modal">Fermer</button>
                @if(session()->get('userdata')['user_profil'] == '7')
                <button type="button" class="btn btn-outline-primary btn-rounded" onclick="ouvrir_modal_medecins_fichiers()"><i class="bi bi-folder2-open me-1"></i>Voir les fichiers</button>
                @endif

                <button type="button" class="btn btn-primary btn-rounded" onclick="envoyer_fichier_medecins()"><i class="bi bi-upload me-1"></i>Envoyer</button>
            </div>
        </div>
    </div>
</div>
<style>
    .modal-medecins-vue{
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 18px 40px rgba(16,24,40,0.18);
        border: none;
    }
    .modal-medecins-header{
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border-bottom: none;
    }
    .medecins-icon{
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: rgba(255,255,255,0.18);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        border: 1px solid rgba(255,255,255,0.25);
    }
    .medecins-card{
        background: #f8fafc;
        border: 1px solid #e6eef7;
        border-radius: 14px;
        padding: 16px;
        box-shadow: 0 6px 16px rgba(16,24,40,0.06);
    }
    .medecins-label{
        font-weight: 600;
        color: #334155;
    }
    .medecins-input{
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #fff;
        box-shadow: none;
    }
    .medecins-input:focus{
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.15);
    }
    .medecins-help{ color:#64748b; }
    .medecins-footer{ border-top: none; }
    .btn-rounded{ border-radius: 999px; }
    body.modal-open::before{
        content: "";
        position: fixed;
        inset: 0;
        background-color: rgba(15, 23, 42, 0.35);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 1040;
    }
    .modal{ z-index: 1055; }
    .modal-backdrop{ background-color: transparent !important; }
</style>
<div class="modal fade" id="modalMedecinsFichiers" tabindex="-1" aria-labelledby="modalMedecinsFichiersLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMedecinsFichiersLabel">Fichiers mÃ©decins</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive" style="max-height: 380px;">
                    <table class="table table-sm align-middle mb-0" id="tableMedecinsFichiers">
                        <thead class="table-light">
                            <tr>
                                <th>Prestataire</th>
                                <th>Fichier</th>
                                <th>Taille</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div id="medecinsFichiersStatus" class="alert d-none mt-3" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
<script>
let dtPrestataires = null;
function ouvrir_modal_prestataires(){
    const el = document.getElementById('modalPrestataires');
    if(!el) return;
    const m = window.bootstrap ? new window.bootstrap.Modal(el) : null;
    if(m){ m.show(); } else { el.style.display='block'; }
    if (typeof window.ensureDataTablesAssets === 'function') {
        window.ensureDataTablesAssets().then(initialiser_datatable_prestataires, function(error){
            console.error('Échec du chargement des tableaux des prestataires.', error);
            if (window.Swal && typeof window.Swal.fire === 'function') {
                window.Swal.fire('Erreur', 'Le tableau interactif n’a pas pu être chargé.', 'error');
            }
            initialiser_datatable_prestataires();
        });
        return;
    }
    initialiser_datatable_prestataires();
}
function alimenter_filtre_communes(communes){
    const sel = document.getElementById('filterCommune');
    if(!sel) return;
    const current = sel.value || '';
    const escapeHtml = (str) => String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

    const valeurs = Array.from(new Set((communes || [])
        .map(v => String(v || '').trim())
        .filter(Boolean)))
        .sort((a, b) => a.localeCompare(b, 'fr', { sensitivity: 'base' }));

    sel.innerHTML = '<option value="">Toutes</option>'
        + valeurs.map(v => '<option value="' + escapeHtml(v) + '">' + escapeHtml(v) + '</option>').join('');

    if (current && valeurs.includes(current)) {
        sel.value = current;
    }
}
function initialiser_datatable_prestataires(){
    try{
        const rechargerTable = function(){
            if (dtPrestataires) {
                dtPrestataires.ajax.reload(null, false);
            } else {
                initialiser_datatable_prestataires();
            }
        };

        if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.DataTable) {
            // Fallback simple sans DataTables
            const inf = document.getElementById('filterInformatise')?.value || '';
            const commune = document.getElementById('filterCommune')?.value || '';
            const type = document.getElementById('filterTypePrestataire')?.value || '';
            const params = new URLSearchParams();
            if(type !== '') params.append('type', type);
            if(commune !== '') params.append('commune', commune);
            if(inf !== '') params.append('informatise', inf);
            const url = '{{ url('prestataires') }}' + (params.toString() ? ('?'+params.toString()) : '');
            fetch(url, { headers: { 'Accept':'application/json' }, credentials: 'same-origin' })
                .then(r=>r.json())
                .then(json=>{
                    alimenter_filtre_communes((json && json.communes) ? json.communes : []);
                    const tbody = document.querySelector('#tablePrestataires tbody');
                    const rows = (json && json.success) ? (json.prestataires||[]) : [];
                    if(rows.length===0){ tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Aucun rÃƒÂ©sultat</td></tr>'; return; }
                    const parts = rows.map(r=>{
                        const actif = r.actif ? '<span class="badge bg-success">Oui</span>' : '<span class="badge bg-secondary">Non</span>';
                        const info = r.informatise ? '<span class="badge bg-info text-dark">Oui</span>' : '<span class="badge bg-warning text-dark">Non</span>';
                        return '<tr>'
                            +'<td>'+ (r.nompresta||'') +'</td>'
                            +'<td>'+ (r.ville||'') +'</td>'
                            +'<td>'+ (r.commune||'') +'</td>'
                            +'<td>'+ (r.contact||'') +'</td>'
                            +'<td>'+ info +'</td>'
                            +'<td>'+ actif +'</td>'
                            +'</tr>';
                    });
                    tbody.innerHTML = parts.join('');
                })
                .catch(()=>{
                    const tbody = document.querySelector('#tablePrestataires tbody');
                    tbody.innerHTML = '<tr><td colspan="6" class="text-danger">Erreur de chargement</td></tr>';
                });

            ['filterInformatise', 'filterCommune', 'filterTypePrestataire'].forEach(function(id){
                const el = document.getElementById(id);
                if(el){ el.onchange = rechargerTable; }
            });
            return;
        }
        const $ = window.jQuery;
        if (dtPrestataires) { dtPrestataires.ajax.reload(null, false); return; }
        dtPrestataires = $('#tablePrestataires').DataTable({
            processing: true,
            deferRender: true,
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            ajax: {
                url: '{{ url('prestataires') }}',
                data: function(d){
                    const inf = document.getElementById('filterInformatise')?.value || '';
                    const commune = document.getElementById('filterCommune')?.value || '';
                    const type = document.getElementById('filterTypePrestataire')?.value || '';
                    if(type !== '') d.type = type;
                    if(commune !== '') d.commune = commune;
                    if(inf !== '') d.informatise = inf;
                },
                dataSrc: function(json){
                    alimenter_filtre_communes((json && json.communes) ? json.communes : []);
                    return (json && json.success) ? (json.prestataires || []) : [];
                }
            },
            columns: [
                { data: 'nompresta', defaultContent: '' },
                { data: 'ville', defaultContent: '' },
                { data: 'commune', defaultContent: '' },
                { data: 'contact', defaultContent: '' },
                { data: null, render: function(_d,_t,row){
                    const v = (row.informatise ?? row.INFORMATISE ?? row.Informatise ?? 0);
                    const isYes = (v === 1 || v === '1' || v === true);
                    return isYes ? '<span class="badge bg-info text-dark">Oui</span>' : '<span class="badge bg-warning text-dark">Non</span>';
                }, orderable: false, searchable: false },
                { data: 'actif', render: function(d){ return d ? '<span class="badge bg-success">Oui</span>' : '<span class="badge bg-secondary">Non</span>'; }, orderable: false, searchable: false }
            ],
            order: [[0, 'asc']],
            destroy: true,
        });
        ['filterInformatise', 'filterCommune', 'filterTypePrestataire'].forEach(function(id){
            const el = document.getElementById(id);
            if(el){ el.onchange = rechargerTable; }
        });
    }catch(e){ console.error(e); }
}
function ouvrir_modal_creation_prestataire(){
    const el = document.getElementById('modalPrestataireCreate');
    if(!el) return;
    const m = window.bootstrap ? new window.bootstrap.Modal(el) : null;
    if(m){ m.show(); } else { el.style.display='block'; }
}
async function creer_prestataire(){
    const data = {
        nompresta: document.getElementById('cr_nompresta').value.trim(),
        libelcheq: document.getElementById('cr_libelcheq').value.trim(),
        adresse: document.getElementById('cr_adresse').value.trim(),
        ville: document.getElementById('cr_ville').value.trim(),
        commune: document.getElementById('cr_commune').value.trim(),
        tel: document.getElementById('cr_tel').value.trim(),
        email: document.getElementById('cr_email').value.trim(),
        _token: '{{ csrf_token() }}'
    };
    if(!data.nompresta){ alert('Veuillez saisir le nom'); return; }
    try{
        const res = await fetch('{{ url('prestataires') }}', {
            method: 'POST',
            headers: { 'Accept':'application/json', 'X-CSRF-TOKEN': data._token },
            body: (function(){ const f=new FormData(); Object.keys(data).forEach(k=>{ if(k!=='_token') f.append(k, data[k]); }); return f; })()
        });
        const json = await res.json();
        if(!json.success){ throw new Error(json.message||'Echec enregistrement'); }
        if(window.bootstrap){
            try{ new window.bootstrap.Modal(document.getElementById('modalPrestataireCreate')).hide(); }catch(e){}
        }
        if (window.jQuery && dtPrestataires) { dtPrestataires.ajax.reload(null, false); }
    }catch(e){ console.error(e); alert('Erreur: '+e.message); }
}

function imprimer_prestataires(){
    try{
        // RÃƒÂ©cupÃƒÂ©rer les donnÃƒÂ©es depuis DataTables si prÃƒÂ©sent, sinon via AJAX
        const buildAndPrint = (rows)=>{
            const logoUrl = "{{ asset('thm/img/logoweb.png') }}";
            const titre = 'Liste des Prestataires';
            const now = new Date();
            const gen = now.toLocaleDateString() + ' ' + now.toLocaleTimeString();
            const styles = '\n'
                + '        *{box-sizing:border-box}\n'
                + '        body{font-family:Arial,Helvetica,sans-serif;color:#1f2d3d;margin:24px}\n'
                + '        .cover{display:flex;flex-direction:column;align-items:center;justify-content:center;height:80vh;text-align:center}\n'
                + '        .brand img{height:72px;border-radius:6px;margin-bottom:16px}\n'
                + '        h1{font-size:28px;margin:0 0 8px 0}\n'
                + '        .meta{color:#6c757d;font-size:13px}\n'
                + '        .page-break{page-break-before:always}\n'
                + '        .table-wrap{border:1px solid #e9ecef;border-radius:12px;overflow:hidden;margin-top:16px}\n'
                + '        table{width:100%;border-collapse:collapse}\n'
                + '        th,td{border:1px solid #dee2e6;padding:10px 12px;font-size:13px}\n'
                + '        th{background:#e9f2ff;color:#073460;text-align:left;text-transform:uppercase;font-size:12px;letter-spacing:.3px;border-bottom:2px solid #cfe2ff}\n'
                + '        tbody tr:nth-child(even){background:#f8fbff}\n'
                + '        .badge{display:inline-block;border-radius:999px;padding:.35rem .6rem;font-weight:600;font-size:11px;color:#fff}\n'
                + '        .bg-success{background:#28a745}\n'
                + '        .bg-secondary{background:#6c757d}\n'
                + '        @media print{@page{size:A4;margin:14mm} body{margin:0}}\n';
            const w = window.open('', '_blank');
            if(!w){ return; }
            w.document.write('<!DOCTYPE html><html><head><title>'+titre+'</title><meta charset="utf-8">\n<style>'+styles+'</style></head><body>');
            // Page de garde
            w.document.write('<section class="cover">'
                + '<div class="brand"><img src="'+logoUrl+'" alt="Logo"></div>'
                + '<h1>'+titre+'</h1>'
                + '<div class="meta">GÃƒÂ©nÃƒÂ©rÃƒÂ© le '+gen+'</div>'
                + '</section>');
            // Liste
            const thead = '<thead><tr><th>Nom</th><th>Ville</th><th>Commune</th><th>Contact</th><th>InformatisÃƒÂ©</th><th>Actif</th></tr></thead>';
            const body = (rows||[]).map(r=>{
                const actif = r.actif ? '<span class="badge bg-success">Oui</span>' : '<span class="badge bg-secondary">Non</span>';
                const v = (r.informatise ?? r.INFORMATISE ?? r.Informatise ?? 0);
                const info = (v === 1 || v === '1' || v === true) ? '<span class="badge bg-info text-dark">Oui</span>' : '<span class="badge bg-warning text-dark">Non</span>';
                return '<tr>'
                    +'<td>'+(r.nompresta||'')+'</td>'
                    +'<td>'+(r.ville||'')+'</td>'
                    +'<td>'+(r.commune||'')+'</td>'
                    +'<td>'+(r.contact||'')+'</td>'
                    +'<td>'+info+'</td>'
                    +'<td>'+actif+'</td>'
                    +'</tr>';
            }).join('');
            w.document.write('<section class="page-break"><div class="table-wrap"><table>'+thead+'<tbody>'+body+'</tbody></table></div></section>');
            w.document.write('</body></html>');
            w.document.close();
            w.focus();
            w.print();
        };
        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable && dtPrestataires) {
            const data = dtPrestataires.rows({ search: 'applied' }).data().toArray();
            buildAndPrint(data);
        } else {
            const inf = document.getElementById('filterInformatise')?.value || '';
            const params = new URLSearchParams();
            if(inf !== '') params.append('informatise', inf);
            const url = '{{ url('prestataires') }}' + (params.toString() ? ('?'+params.toString()) : '');
            fetch(url, { headers: { 'Accept':'application/json' }, credentials: 'same-origin' })
                .then(r=>r.json())
                .then(json=> buildAndPrint((json && json.success)?(json.prestataires||[]):[]))
                .catch(()=> buildAndPrint([]));
        }
    }catch(e){ console.error(e); }
}
function ouvrir_modal_medecins(){
    const el = document.getElementById('modalMedecins');
    if(!el) return;
    const input = document.getElementById('medecinsCsvFile');
    if(input) input.value = '';
    afficher_statut_medecins('', '');
    const m = window.bootstrap ? new window.bootstrap.Modal(el) : null;
    if(m){ m.show(); } else { el.style.display = 'block'; }
}

function afficher_statut_medecins(message, type){
    const el = document.getElementById('medecinsUploadStatus');
    if(!el) return;
    if(!message){
        el.className = 'alert d-none';
        el.textContent = '';
        return;
    }
    el.className = 'alert alert-' + (type || 'info');
    el.textContent = message;
}

async function envoyer_fichier_medecins(){
    const input = document.getElementById('medecinsCsvFile');
    if(!input || !input.files || !input.files[0]){
        afficher_statut_medecins('Veuillez sÃ©lectionner un fichier CSV.', 'warning');
        return;
    }
    const file = input.files[0];
    if(!file.name.toLowerCase().endsWith('.csv')){
        afficher_statut_medecins('Format non valide. Le fichier doit Ãªtre en CSV.', 'warning');
        return;
    }
    const form = new FormData();
    form.append('fichier', file);
    form.append('_token', '{{ csrf_token() }}');
    afficher_statut_medecins('Envoi en cours...', 'info');
    try{
        const res = await fetch('{{ url('medecins_fichiers_upload') }}', {
            method: 'POST',
            body: form,
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin'
        });
        const json = await res.json();
        if(!json.success){ throw new Error(json.message || 'Envoi Ã©chouÃ©.'); }
        afficher_statut_medecins('Fichier envoyÃ© avec succÃ¨s.', 'success');
        input.value = '';
        charger_medecins_fichiers();
    }catch(e){
        console.error(e);
        afficher_statut_medecins('Erreur: ' + (e.message || 'Envoi Ã©chouÃ©.'), 'danger');
    }
}

function ouvrir_modal_medecins_fichiers(){
    const el = document.getElementById('modalMedecinsFichiers');
    if(!el) return;
    const m = window.bootstrap ? new window.bootstrap.Modal(el) : null;
    charger_medecins_fichiers();
    if(m){ m.show(); } else { el.style.display = 'block'; }
}

function formatBytes(bytes){
    if(!bytes && bytes !== 0) return '-';
    const sizes = ['o','Ko','Mo','Go'];
    const i = bytes === 0 ? 0 : Math.floor(Math.log(bytes) / Math.log(1024));
    return (bytes / Math.pow(1024, i)).toFixed(i ? 1 : 0) + ' ' + sizes[i];
}

async function charger_medecins_fichiers(){
    const tbody = document.querySelector('#tableMedecinsFichiers tbody');
    const status = document.getElementById('medecinsFichiersStatus');
    if(status){ status.className = 'alert d-none'; status.textContent = ''; }
    if(!tbody) return;
    tbody.innerHTML = '<tr><td colspan="5">Chargement...</td></tr>';
    try{
        const res = await fetch('{{ url('medecins_fichiers_liste') }}', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
        const json = await res.json();
        if(!json.success){ throw new Error(json.message || 'Chargement Ã©chouÃ©'); }
        const rows = json.fichiers || [];
        if(rows.length === 0){
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Aucun fichier</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map(r=>{
            const date = r.created_at ? new Date(r.created_at).toLocaleString() : '-';
            const url = '{{ url('medecins_fichiers_telecharger') }}/' + r.id;
            return '<tr>'
                + '<td>' + (r.nompresta || r.codpresta || '-') + '</td>'
                + '<td>' + (r.nom_fichier || 'fichier.csv') + '</td>'
                + '<td>' + formatBytes(r.taille) + '</td>'
                + '<td>' + date + '</td>'
                + '<td><a class="btn btn-sm btn-outline-primary" href="' + url + '"><i class="bi bi-download me-1"></i>TÃ©lÃ©charger</a></td>'
                + '</tr>';
        }).join('');
    }catch(e){
        console.error(e);
        tbody.innerHTML = '<tr><td colspan="5" class="text-danger">Erreur de chargement</td></tr>';
        if(status){ status.className = 'alert alert-danger'; status.textContent = 'Erreur lors du chargement des fichiers.'; }
    }
}

// Fonction pour ouvrir le modal d'information sur un bon
function ouvrir_modal_information_bon(){
    const modalEl = document.getElementById('modalInformationBon');
    if(!modalEl) return;
    const modal = window.bootstrap ? new window.bootstrap.Modal(modalEl) : null;

    // RÃ©initialiser le formulaire
    document.getElementById('numero_bon_recherche').value = '';
    document.getElementById('resultat_information_bon').style.display = 'none';
    document.getElementById('message_erreur_bon').style.display = 'none';
    document.getElementById('chargement_bon').style.display = 'none';

    if(modal){ modal.show(); } else { modalEl.style.display='block'; }
}

// Fonction pour rechercher les informations d'un bon
async function rechercher_information_bon(){
    const numeroBon = document.getElementById('numero_bon_recherche').value.trim();
    const resultatDiv = document.getElementById('resultat_information_bon');
    const detailsBody = document.getElementById('details_bon');
    const messageErreur = document.getElementById('message_erreur_bon');
    const chargement = document.getElementById('chargement_bon');

    // Masquer les sections
    resultatDiv.style.display = 'none';
    messageErreur.style.display = 'none';

    if(!numeroBon){
        messageErreur.textContent = 'Veuillez entrer un numÃ©ro de bon.';
        messageErreur.style.display = 'block';
        return;
    }

    // Afficher le chargement
    chargement.style.display = 'block';

    try{
        // Appel API pour rÃ©cupÃ©rer les informations du bon
        const response = await fetch('{{ url('information-bon') }}/' + encodeURIComponent(numeroBon), {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            credentials: 'same-origin'
        });

        const data = await response.json();

        // Masquer le chargement
        chargement.style.display = 'none';

        if(!data.success){
            messageErreur.textContent = data.message || 'Bon introuvable.';
            messageErreur.style.display = 'block';
            return;
        }

        // Afficher les informations du bon
        const bon = data.bon;
        const escapeHtml = (str) => String(str || '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;','\'':'&#39;'}[c]));

        // DÃ©finir les labels personnalisÃ©s selon la source du bon
        let labelMontant = 'Montant total';
        let labelPartSogemad = 'Part SOGEMAD';
        let labelPartAssure = 'Part assuré';
        let labelTypeService = 'Type de service';

        if (bon.source_table === 'Pharmacie') {
            labelMontant = 'Montant du bon';
            labelPartSogemad = 'Montant remboursÃ©';
            labelPartAssure = 'Montant à charge';
        } else if (bon.source_table === 'Service MÃ©dical') {
            labelMontant = 'Montant du soin';
            labelPartSogemad = 'Montant remboursÃ©';
            labelPartAssure = 'Ticket modérateur';
        } else if (bon.source_table === 'Analyse/Radio') {
            labelMontant = 'Montant brut';
            labelPartSogemad = 'Part SOGEMAD';
            labelPartAssure = 'Ticket modérateur';
        } else if (bon.source_table === 'Consultation') {
            labelMontant = 'Montant de la consultation';
            labelPartSogemad = 'Montant pris en charge';
            labelPartAssure = 'Non applicable';
            labelTypeService = 'Type de consultation';
        }

        const rows = [
            { label: 'Source du bon', value: bon.source_table || '-' },
            { label: 'NumÃ©ro du bon', value: bon.numero || '-' },
            { label: 'BÃ©nÃ©ficiaire', value: bon.beneficiaire || '-' },
            { label: 'Matricule', value: bon.matricule || '-' },
            { label: 'Date de service', value: bon.date_service || '-' },
            { label: 'Prestataire', value: bon.prestataire || '-' },
            { label: labelTypeService, value: bon.source_table === 'Consultation'
                ? (bon.type_consultation || '-')
                : (bon.type_service || '-') },
            { label: labelMontant, value: bon.montant ? (Number(bon.montant).toLocaleString('fr-FR') + ' FCFA') : '-' },
            { label: labelPartSogemad, value: bon.part_sogemad ? (Number(bon.part_sogemad).toLocaleString('fr-FR') + ' FCFA') : '-' },
            { label: labelPartAssure, value: bon.part_assure ? (Number(bon.part_assure).toLocaleString('fr-FR') + ' FCFA') : '-' },
            { label: 'Statut', value: bon.statut || '-' }
        ];

        detailsBody.innerHTML = rows.map(row =>
            `<tr><th>${escapeHtml(row.label)}</th><td>${escapeHtml(row.value)}</td></tr>`
        ).join('');

        resultatDiv.style.display = 'block';

    }catch(error){
        console.error('Erreur:', error);
        chargement.style.display = 'none';
        messageErreur.textContent = 'Une erreur est survenue lors de la recherche. Veuillez rÃ©essayer.';
        messageErreur.style.display = 'block';
    }
}

// Permettre la recherche avec la touche EntrÃ©e
document.addEventListener('DOMContentLoaded', function(){
    const inputBon = document.getElementById('numero_bon_recherche');
    if(inputBon){
        inputBon.addEventListener('keypress', function(e){
            if(e.key === 'Enter'){
                rechercher_information_bon();
            }
        });
    }
});

</script>


