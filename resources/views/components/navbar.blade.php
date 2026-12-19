@php
    $navbarProfileId = (int) (session()->get('userdata.user_profil') ?? 0);
    $navbarProfileTheme = 'siege';
    if ($navbarProfileId === 12) {
        $navbarProfileTheme = 'pharmacie';
    } elseif ($navbarProfileId === 13) {
        $navbarProfileTheme = 'clinique';
    } elseif ($navbarProfileId === 14) {
        $navbarProfileTheme = 'chu';
    } elseif ($navbarProfileId === 16) {
        $navbarProfileTheme = 'optique';
    } elseif ($navbarProfileId === 17) {
        $navbarProfileTheme = 'dentaire';
    } elseif ($navbarProfileId === 18) {
        $navbarProfileTheme = 'site';
    }
@endphp
<style>
    .layout-navbar-fixed .layout-wrapper:not(.layout-without-menu) .layout-page {
        padding-top: 0 !important;
    }

    .modern-navbar {
        --navbar-accent: #d71920;
        --navbar-accent-dark: #a90f16;
        --navbar-accent-soft: #fff1f1;
        --navbar-surface: #fff8f8;
        position: sticky;
        top: 0;
        z-index: 1081;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        width: 100%;
        min-height: 84px;
        margin: 0;
        padding: 15px 20px;
        overflow: visible;
        border: 0;
        border-bottom: 3px solid var(--navbar-accent);
        background: var(--navbar-surface);
        font-family: 'Public Sans', 'Segoe UI', Arial, sans-serif;
    }

    .modern-navbar.profile-theme-pharmacie {
        --navbar-accent: #168455;
        --navbar-accent-dark: #126342;
        --navbar-accent-soft: #e9f7f0;
        --navbar-surface: #f5fbf7;
    }

    .modern-navbar.profile-theme-clinique {
        --navbar-accent: #2563eb;
        --navbar-accent-dark: #1d4ed8;
        --navbar-accent-soft: #eff6ff;
        --navbar-surface: #f6f9ff;
    }

    .modern-navbar.profile-theme-chu {
        --navbar-accent: #7c3aed;
        --navbar-accent-dark: #5b21b6;
        --navbar-accent-soft: #f3edff;
        --navbar-surface: #faf7ff;
    }

    .modern-navbar.profile-theme-optique {
        --navbar-accent: #0891b2;
        --navbar-accent-dark: #0e7490;
        --navbar-accent-soft: #e6f8fc;
        --navbar-surface: #f4fcfe;
    }

    .modern-navbar.profile-theme-dentaire {
        --navbar-accent: #0f766e;
        --navbar-accent-dark: #115e59;
        --navbar-accent-soft: #e6f6f4;
        --navbar-surface: #f4fbfa;
    }

    .modern-navbar.profile-theme-site {
        --navbar-accent: #475569;
        --navbar-accent-dark: #334155;
        --navbar-accent-soft: #f1f5f9;
        --navbar-surface: #f8fafc;
    }

    .modern-navbar-start,
    .modern-navbar-identity,
    .modern-navbar-actions,
    .modern-navbar-support,
    .modern-navbar-contact {
        display: flex;
        align-items: center;
    }

    .modern-navbar-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        width: 100%;
        min-width: 0;
    }

    .modern-navbar-inner > .app-brand.demo {
        display: none !important;
    }

    .modern-navbar-start { gap: 14px; min-width: 0; }

    .modern-navbar-toggle {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        padding: 0;
        border: 1px solid var(--navbar-accent-soft);
        border-radius: 11px;
        background: var(--navbar-accent-soft);
        color: var(--navbar-accent);
        font-size: 1.15rem;
    }

    .modern-navbar-toggle:hover,
    .modern-navbar-toggle:focus-visible {
        border-color: var(--navbar-accent);
        background: var(--navbar-accent-soft);
        color: var(--navbar-accent);
        outline: none;
    }

    .modern-navbar-brand-icon,
    .modern-navbar-avatar {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: var(--navbar-accent-soft);
        color: var(--navbar-accent);
        font-size: 1.15rem;
    }

    .modern-navbar-brand {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .modern-navbar-brand-copy {
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }

    .modern-navbar-brand-name {
        max-width: 300px;
        overflow: hidden;
        color: #1d2939;
        font-size: 0.95rem;
        font-weight: 750;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .modern-navbar-profile {
        max-width: 100%;
        min-height: 21px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2px 8px;
        overflow: hidden;
        border-radius: 999px;
        background: var(--navbar-accent-soft);
        color: var(--navbar-accent-dark);
        font-size: 0.68rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .modern-navbar-profile-label {
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .modern-navbar-support {
        justify-content: center;
        gap: 10px;
        min-width: 0;
    }

    .modern-navbar-contact {
        min-height: 44px;
        gap: 8px;
        padding: 0 12px;
        border: 1px solid #edf0f4;
        border-radius: 11px;
        background: #f9fafb;
        color: #667085;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    .modern-navbar-contact i {
        color: var(--navbar-accent);
        font-size: 1rem;
    }

    .modern-navbar-contact a {
        color: #344054;
        font-weight: 700;
        text-decoration: none;
    }

    .modern-navbar-contact a:hover { color: var(--navbar-accent); }

    .modern-navbar-actions {
        flex: 0 0 auto;
        gap: 14px;
    }

    .modern-navbar-identity {
        gap: 10px;
        min-width: 0;
    }

    .modern-navbar-avatar {
        border-radius: 50%;
        background: linear-gradient(135deg, var(--navbar-accent), var(--navbar-accent-dark));
        color: #fff;
        font-size: 0.95rem;
        font-weight: 750;
    }

    .modern-navbar-user {
        min-width: 0;
        display: flex;
        flex-direction: column;
        line-height: 1.35;
    }

    .modern-navbar-user-label {
        color: #98a2b3;
        font-size: 0.67rem;
    }

    .modern-navbar-user-name {
        max-width: 170px;
        overflow: hidden;
        color: #1d2939;
        font-size: 0.8rem;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .modern-navbar-logout {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 13px;
        border: 1px solid #f0c5c7;
        border-radius: 10px;
        background: var(--navbar-accent-soft);
        color: var(--navbar-accent-dark);
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
    }

    .modern-navbar-logout:hover,
    .modern-navbar-logout:focus-visible {
        border-color: #eaa1a4;
        background: #ffe4e5;
        color: var(--navbar-accent-dark);
        outline: none;
    }

    @media (max-width: 1250px) {
        .modern-navbar-support { gap: 6px; }
        .modern-navbar-contact { padding-inline: 9px; }
        .modern-navbar-contact-label { display: none; }
    }

    @media (max-width: 900px) {
        .modern-navbar-support { display: none; }
        .modern-navbar-actions { margin-left: auto; }
    }

    @media (max-width: 600px) {
        .modern-navbar {
            width: 100%;
            min-height: 60px;
            gap: 8px;
            margin: 0;
            padding: 7px 10px;
        }

        .modern-navbar-start { gap: 9px; }
        .modern-navbar-brand-icon,
        .modern-navbar-avatar { width: 38px; height: 38px; flex-basis: 38px; }
        .modern-navbar-brand-name { max-width: 38vw; font-size: 0.82rem; }
        .modern-navbar-profile { max-width: 38vw; font-size: 0.63rem; }
        .modern-navbar-actions { gap: 8px; }
        .modern-navbar-user { display: none; }
        .modern-navbar-logout { width: 40px; min-height: 40px; padding: 0; }
        .modern-navbar-logout span { display: none; }
    }
</style>

<nav class="modern-navbar layout-navbar profile-theme-{{ $navbarProfileTheme }}" aria-label="Navigation principale">
    <div class="modern-navbar-inner">
    <div class="modern-navbar-start">
        <div class="layout-menu-toggle d-xl-none">
            <a class="modern-navbar-toggle" href="javascript:void(0)" aria-label="Ouvrir le menu de navigation">
                <i class="ti ti-menu-2" aria-hidden="true"></i>
            </a>
        </div>
        <div class="modern-navbar-brand">
            <span class="modern-navbar-brand-icon" aria-hidden="true"><i class="ti ti-building"></i></span>
            <div class="modern-navbar-brand-copy">
                <span class="modern-navbar-brand-name">{{ session()->get('userdata')['nompresta'] ?? '' }}</span>
                <span class="modern-navbar-profile">
                    <i class="ti ti-user-shield" aria-hidden="true"></i>
                    <span class="modern-navbar-profile-label">{{ session()->get('userdata')['menu'] ?? '' }}</span>
                </span>
            </div>
        </div>
    </div>

    {{-- <div class="modern-navbar-support" aria-label="Contacts d’assistance">
        <div class="modern-navbar-contact">
            <i class="ti ti-headset" aria-hidden="true"></i>
            <span class="modern-navbar-contact-label">Prise en charge</span>
            <a href="tel:0152108112">01 52 10 81 12</a>
        </div>
        <div class="modern-navbar-contact">
            <i class="ti ti-device-desktop" aria-hidden="true"></i>
            <span class="modern-navbar-contact-label">Informatique</span>
            <a href="tel:0757359519">07 57 35 95 19</a>
        </div>
        <div class="modern-navbar-contact">
            <i class="ti ti-receipt" aria-hidden="true"></i>
            <span class="modern-navbar-contact-label">Chèques / Factures</span>
            <a href="tel:0141253132">01 41 25 31 32</a>
        </div>
    </div> --}}

    <div class="modern-navbar-actions" id="navbar-collapse">
        <div class="modern-navbar-identity">
            <span class="modern-navbar-avatar" aria-hidden="true">{{substr(session()->get('userdata')['user_first_name'] ?? '?', 0, 1)}}</span>
            <span class="modern-navbar-user">
                <span class="modern-navbar-user-label">Connecté en tant que</span>
                <strong class="modern-navbar-user-name">{{session()->get('userdata')['user_first_name'] ?? ''}} {{session()->get('userdata')['user_last_name'] ?? ''}}</strong>
            </span>
        </div>
        <a class="modern-navbar-logout" href="{{URL('deconnexion')}}" aria-label="Se déconnecter">
            <i class="ti ti-logout" aria-hidden="true"></i>
            <span>Se déconnecter</span>
        </a>
    </div>
    </div>
</nav>

@if(false)
<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center" id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0   d-xl-none ">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="ti ti-menu-2 ti-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <!-- Search -->
        {{-- <div class="navbar-nav align-items-center cacher_sur_mobile" style="background: #ffff1a; color: black; font-weight: bold; border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); border: 1px dashed #0000ff;">
            <div style=""><i class="menu-icon tf-icons ti ti-building"></i><?=session()->get('userdata')['nompresta'];?> &nbsp;</div>
        </div> --}}
        <div class="navbar-nav navbar-context cacher_sur_mobile">
            <div class="navbar-context-icon" aria-hidden="true">
                <i class="ti ti-building"></i>
            </div>
            <strong><?=session()->get('userdata')['nompresta'];?></strong>
        </div>
        &nbsp;&nbsp;&nbsp;
        <div class="navbar-nav navbar-context navbar-support cacher_sur_mobile">
            <div class="navbar-context-icon" aria-hidden="true">
                <i class="ti ti-headset"></i>
            </div>
            <span><strong>Prise en charge :</strong> 01 52 10 81 12 &nbsp;·&nbsp; <strong>Informatique :</strong> 07 57 35 95 19 &nbsp;·&nbsp; <strong>Chèq/Fact :</strong> 01 41 25 31 32</span>
        </div>
        @php
                $carbon = \Carbon\Carbon::now()->locale('fr_FR');
                $jour_semaine = $carbon->dayOfWeekIso; // 6 = samedi, 7 = dimanche
                $date_du_jour = $carbon->format('Y-m-d');
                // Liste des jours fériés (exemple pour 2026, à adapter selon le pays)
                $jours_feries = [
                    '2026-01-01', // Jour de l'an
                    '2026-04-06', // Lundi de Pâques
                    '2026-05-01', // Fête du Travail
                    '2026-05-08', // Victoire 1945
                    '2026-05-14', // Ascension
                    '2026-05-25', // Lundi de Pentecôte
                    '2026-07-14', // Fête nationale
                    '2026-08-15', // Assomption
                    '2026-11-01', // Toussaint
                    '2026-11-11', // Armistice
                    '2026-12-25', // Noël
                ];
                $ferme = in_array($jour_semaine, [6,7]) || in_array($date_du_jour, $jours_feries);
            @endphp
         <div class="navbar-nav align-items-center">
         @if($ferme)
             <!--<a onclick="openFullscreen()" class="btn btn-sm btn-facebook waves-effect" href="#" style="background: red; color: #fff; border-radius: 12px; padding: 8px 18px; border-color:#ffe9c6; "><i class="ti ti-alert-triangle me-2" style="font-size: 1.1em;"></i>Le service prise en charge est fermé</a> -->
         @endif
         </div>

        {{-- <div class="navbar-nav align-items-center cacher_sur_mobile" style="background: #ffff1a; color: black; font-weight: bold; border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); border: 1px dashed #0000ff;">
            <div style="">&nbsp; <i class="menu-icon tf-icons ti ti-phone"></i>27 20 22 09 71 / 01 53 43 44 45 / 07 57 35 95 19 &nbsp;</div>
        </div>&nbsp;&nbsp;&nbsp; --}}
        {{-- <div class="navbar-nav align-items-center"> --}}
            {{-- {!! QrCode::size(60)->generate('tel:0757359519') !!} --}}
            {{-- <a onclick="openFullscreen()" class="btn btn-sm btn-facebook waves-effect" href="#">Plein écran</a> --}}
        {{-- </div> --}}
        {{-- <div class="navbar-nav align-items-center"> --}}
            {{-- {!! QrCode::size(60)->generate('tel:0757359519') !!} --}}
            {{-- <a onclick="closeFullscreen()" class="btn btn-sm btn-facebook waves-effect" href="#" class="footer-link me-4">Mode normal</a> --}}
        {{-- </div> --}}
        {{-- <div class="navbar-nav align-items-center"> --}}
            {{-- {!! QrCode::size(60)->generate('tel:0757359519') !!} --}}
            {{-- <a onclick="openFullscreen()" class="btn btn-sm btn-facebook waves-effect" href="#">Plein écran</a> --}}
        {{-- </div> --}}
        {{-- <div class="navbar-nav align-items-center"> --}}
            {{-- {!! QrCode::size(60)->generate('tel:0757359519') !!} --}}
            {{-- <a onclick="closeFullscreen()" class="btn btn-sm btn-facebook waves-effect" href="#" class="footer-link me-4">Mode normal</a> --}}
        {{-- </div> --}}

        <!-- /Search -->
        <ul class="navbar-nav flex-row align-items-center ms-auto">
            <!-- Mode IA -->
            <!--<li class="nav-item navbar-dropdown dropdown-user dropdown me-3">-->
            <!--    <button-->
            <!--        data-bs-toggle="modal"-->
            <!--        data-bs-target="#aiChatModal"-->
            <!--        type="button"-->
            <!--        class="btn btn-gradient-ai rounded-pill waves-effect d-flex align-items-center gap-2"-->
            <!--        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; font-weight: 600; font-size: 0.95em; box-shadow: 0 4px 15px rgba(102,126,234,0.3); border: none; padding: 0.5em 1.2em; transition: all 0.3s;">-->
            <!--        <i class="ti ti-sparkles" style="font-size: 1.2em;"></i>-->
            <!--        <span class="cacher_sur_mobile">Mode IA</span>-->
            <!--    </button>-->
            <!--</li>-->
            <li class="nav-item navbar-dropdown dropdown-user dropdown me-3">

            <div style="position: relative; display: inline-block;">
                @if($ferme)
                                <!--<button-->
                                <!--    data-bs-toggle="modal"-->
                                <!--    data-bs-target="#aiChatModal"-->
                                <!--    type="button"-->
                                <!--    class="btn btn-gradient-ai rounded-pill waves-effect d-flex align-items-center gap-2"-->
                                <!--    style="position: absolute; top: -45px; left: 50%; transform: translateX(-50%); background: #ffe9c6; color: #a15c00; font-weight: 600; border-radius: 12px; padding: 8px 18px; box-shadow: 0 2px 8px rgba(161,92,0,0.08); white-space: nowrap;">-->
                                <!--    <i class="ti ti-alert-triangle me-2" style="font-size: 1.1em;"></i>-->
                                <!--    <span>Le service prise en charge est fermé</span>-->
                                <!--</button>-->


                                @endif
                            </div>
            </li>
            <!-- RENOUVELLEMENT MEDICAMENTS EN PHARMACIE --}
            {{-- @if((session()->get('userdata')['user_profil'] == '1')||(session()->get('userdata')['user_profil'] == '3')||(session()->get('userdata')['user_profil'] == '7'))
                @php
                    $nombre_plaf_att  = $all_model->compte_plafond_pharm_att();
                @endphp
                @if(count($nombre_plaf_att) > 0)
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <button data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Plafonds pharmacies atteints : {{$nombre_plaf_att[0]->nbre}} assuré(s)" onclick="affiche_plafonds_atteints();" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); background: green;" type="button" class="btn rounded-pill btn-youtube waves-effect anime_bouton">
                        <i class="ti ti-reload"></i>
                        <div style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-primary rounded-pill ms-auto">{{$nombre_plaf_att[0]->nbre}}</div>&nbsp;
                    </button>
                </li>&nbsp;
                @endif
            @endif --}}
            <!-- PLAFOND EN PHARMACIE -->

            <li class="nav-item navbar-dropdown dropdown-user navbar-user-dropdown">
                <button class="nav-link navbar-user-link" type="button" aria-expanded="false" aria-controls="navbarUserMenu" aria-label="Ouvrir le menu utilisateur">
                    <span class="avatar avatar-online">
                        <span class="avatar-initial rounded-circle">{{substr(session()->get('userdata')['user_first_name'], 0, 1)}}</span>
                    </span>
                    <span class="navbar-user-name">{{session()->get('userdata')['user_first_name']}} {{session()->get('userdata')['user_last_name'] ?? ''}}</span>
                    <i class="ti ti-chevron-down navbar-user-chevron" aria-hidden="true"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" id="navbarUserMenu">
                    <li>
                        <div class="dropdown-item">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <span class="avatar avatar-online">
                                        <span class="avatar-initial rounded-circle">{{substr(session()->get('userdata')['user_first_name'], 0, 1)}}</span>
                                    </span>
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <span class="fw-medium d-block text-truncate">{{session()->get('userdata')['user_first_name']}} {{session()->get('userdata')['user_last_name'] ?? ''}}</span>
                                    <small class="text-muted text-truncate d-block"><strong><?=session()->get('userdata')['nompresta'];?></strong></small>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{URL('deconnexion')}}">
                            <i class="ti ti-logout me-2 ti-sm"></i>
                            <span class="align-middle">Se déconnecter</span>
                        </a>
                    </li>
                </ul>
            </li>
            <!--/ User -->
        </ul>
    </div>
    <!-- Search Small Screens -->
    <div class="navbar-search-wrapper search-input-wrapper  d-none">
        <input onclick="alert('lancement de pop-up aide vidéo...');" type="text" placeholder="Cliquez ici pour sélectionner le menu dans lequel vous souhaitez avoir de l'aide..." aria-label="Cliquez ici pour sélectionner le menu dans lequel vous souhaitez avoir de l'aide..." class="form-control search-input container-xxl border-0">
        <i class="ti ti-x ti-sm search-toggler cursor-pointer"></i>
    </div>
</nav>
<script>
    (function () {
        const dropdown = document.querySelector('#layout-navbar .navbar-user-dropdown');
        const toggle = dropdown?.querySelector('.navbar-user-link');
        if (!dropdown || !toggle) return;

        const closeDropdown = () => {
            dropdown.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        };

        toggle.addEventListener('click', function () {
            const isOpen = dropdown.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });

        document.addEventListener('click', function (event) {
            if (!dropdown.contains(event.target)) closeDropdown();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDropdown();
                toggle.focus();
            }
        });
    })();
</script>
@endif

<!-- Modal IA Chat -->
<div class="modal fade" id="aiChatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.3); background: linear-gradient(135deg, #f6f8fc 0%, #ffffff 100%);">
            <!-- Header -->
            <div class="modal-header border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px 20px 0 0; padding: 1.5rem;">
                <h5 class="modal-title text-white d-flex align-items-center gap-2" style="font-weight: 700;">
                    <i class="ti ti-sparkles" style="font-size: 1.5em;"></i>
                    Assistant IA SOGEMAD
                    <span class="badge bg-light text-primary" style="font-size: 0.7em; padding: 0.3em 0.8em;">Alimenté par IA</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Chat Container -->
            <div class="modal-body" style="padding: 0; height: 500px; display: flex; flex-direction: column;">
                <!-- Messages Area -->
                <div id="aiChatMessages" style="flex: 1; overflow-y: auto; padding: 1.5rem; background: #f6f8fc;">
                    <!-- Welcome Message -->
                    <div class="ai-message-container mb-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="avatar-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="ti ti-robot text-white" style="font-size: 1.3em;"></i>
                            </div>
                            <div class="ai-message" style="background: white; padding: 1rem 1.3rem; border-radius: 15px; max-width: 80%; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                                <p class="mb-2" style="color: #333; line-height: 1.6;">👋 Bonjour ! Je suis votre assistant IA SOGEMAD.</p>
                                <p class="mb-0" style="color: #666; font-size: 0.9em;">Je peux vous aider avec :</p>
                                <ul class="mt-2 mb-0" style="color: #666; font-size: 0.9em; padding-left: 1.2rem;">
                                    <li>Recherche d'informations sur les assurés</li>
                                    <li>Statistiques et analyses</li>
                                    <li>Gestion des bons et prestations</li>
                                    <li>Questions sur les procédures</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Suggestions rapides -->
                <div id="aiQuickSuggestions" class="px-3 py-2" style="background: #fff; border-top: 1px solid #e0e0e0;">
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-sm btn-outline-primary rounded-pill ai-suggestion" data-question="Quels sont les plafonds en pharmacie ?">
                            💊 Plafonds pharmacie
                        </button>
                        <button class="btn btn-sm btn-outline-primary rounded-pill ai-suggestion" data-question="Comment valider une prise en charge ?">
                            ✅ Validation PEC
                        </button>
                        <button class="btn btn-sm btn-outline-primary rounded-pill ai-suggestion" data-question="Statistiques du mois">
                            📊 Statistiques
                        </button>
                    </div>
                </div>

                <!-- Input Area -->
                <div class="p-3" style="background: white; border-top: 2px solid #e0e0e0;">
                    <div class="input-group">
                        <input type="text" id="aiChatInput" class="form-control" placeholder="Posez votre question..." style="border-radius: 25px 0 0 25px; border: 2px solid #667eea; padding: 0.7rem 1.2rem; font-size: 0.95em;">
                        <button class="btn" id="aiSendBtn" type="button" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 0 25px 25px 0; border: none; padding: 0 1.5rem;">
                            <i class="ti ti-send" style="font-size: 1.2em;"></i>
                        </button>
                    </div>
                    <small class="text-muted d-block mt-2" style="font-size: 0.75em; padding-left: 1rem;">
                        <i class="ti ti-info-circle"></i> L'IA peut faire des erreurs. Vérifiez les informations importantes.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animation pour le bouton IA */
    .btn-gradient-ai:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102,126,234,0.4) !important;
    }

    /* Animation des messages */
    @keyframes slideInFromLeft {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideInFromRight {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .ai-message-container {
        animation: slideInFromLeft 0.3s ease-out;
    }

    .user-message-container {
        animation: slideInFromRight 0.3s ease-out;
    }

    /* Scroll personnalisé */
    #aiChatMessages::-webkit-scrollbar {
        width: 8px;
    }

    #aiChatMessages::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    #aiChatMessages::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
    }

    #aiChatMessages::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    /* Effet de frappe pour l'IA */
    @keyframes typing {
        from { opacity: 0.4; }
        to { opacity: 1; }
    }

    .ai-typing {
        animation: typing 0.6s infinite alternate;
    }

    /* Suggestions au survol */
    .ai-suggestion:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102,126,234,0.2);
        transition: all 0.2s;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatMessages = document.getElementById('aiChatMessages');
    const chatInput = document.getElementById('aiChatInput');
    const sendBtn = document.getElementById('aiSendBtn');
    const suggestions = document.querySelectorAll('.ai-suggestion');

    // Gérer l'envoi de messages
    function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;

        // Désactiver le bouton pendant le traitement
        sendBtn.disabled = true;
        chatInput.disabled = true;

        // Ajouter le message utilisateur
        addUserMessage(message);
        chatInput.value = '';

        // Afficher un indicateur de frappe
        showTypingIndicator();

        // Envoyer la requête AJAX au serveur
        fetch('{{ route("ai.process.question") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ question: message })
        })
        .then(response => response.json())
        .then(data => {
            // Supprimer l'indicateur de frappe
            removeTypingIndicator();

            if (data.success) {
                addAIMessage(data.message);
            } else {
                addAIMessage('❌ Erreur: ' + (data.message || 'Une erreur est survenue.'));
            }
        })
        .catch(error => {
            removeTypingIndicator();
            console.error('Erreur:', error);
            addAIMessage('❌ Erreur de connexion. Veuillez réessayer.');
        })
        .finally(() => {
            // Réactiver le bouton
            sendBtn.disabled = false;
            chatInput.disabled = false;
            chatInput.focus();
        });
    }

    // Afficher l'indicateur de frappe
    function showTypingIndicator() {
        const typingHTML = `
            <div id="typingIndicator" class="ai-message-container mb-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="avatar-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="ti ti-robot text-white" style="font-size: 1.3em;"></i>
                    </div>
                    <div class="ai-message" style="background: white; padding: 1rem 1.3rem; border-radius: 15px; max-width: 80%; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <p class="mb-0 ai-typing" style="color: #666; line-height: 1.6;">
                            <i class="ti ti-dots"></i> L'IA analyse votre question...
                        </p>
                    </div>
                </div>
            </div>
        `;
        chatMessages.insertAdjacentHTML('beforeend', typingHTML);
        scrollToBottom();
    }

    // Supprimer l'indicateur de frappe
    function removeTypingIndicator() {
        const indicator = document.getElementById('typingIndicator');
        if (indicator) {
            indicator.remove();
        }
    }

    // Ajouter un message utilisateur
    function addUserMessage(message) {
        const messageHTML = `
            <div class="user-message-container mb-3">
                <div class="d-flex align-items-start gap-3 justify-content-end">
                    <div class="user-message" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1rem 1.3rem; border-radius: 15px; max-width: 80%; box-shadow: 0 2px 8px rgba(102,126,234,0.3);">
                        <p class="mb-0" style="line-height: 1.6;">${escapeHtml(message)}</p>
                    </div>
                    <div class="avatar-icon" style="width: 40px; height: 40px; background: #073454; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <span class="text-white" style="font-weight: 600;">${'<?= substr(session()->get("userdata")["user_first_name"], 0, 1) ?>'}</span>
                    </div>
                </div>
            </div>
        `;
        chatMessages.insertAdjacentHTML('beforeend', messageHTML);
        scrollToBottom();
    }

    // Ajouter un message de l'IA
    function addAIMessage(message) {
        const messageHTML = `
            <div class="ai-message-container mb-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="avatar-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="ti ti-robot text-white" style="font-size: 1.3em;"></i>
                    </div>
                    <div class="ai-message" style="background: white; padding: 1rem 1.3rem; border-radius: 15px; max-width: 80%; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <div style="color: #333; line-height: 1.6;">${message}</div>
                    </div>
                </div>
            </div>
        `;
        chatMessages.insertAdjacentHTML('beforeend', messageHTML);
        scrollToBottom();
    }

    // Faire défiler vers le bas
    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Échapper le HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Event listeners
    sendBtn.addEventListener('click', sendMessage);
    chatInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    // Gérer les suggestions rapides
    suggestions.forEach(suggestion => {
        suggestion.addEventListener('click', function() {
            chatInput.value = this.getAttribute('data-question');
            sendMessage();
        });
    });
});
</script>

<input type="hidden" id="action_affiche_plafonds_atteints" value="{{('affiche_plafonds_atteints')}}">
