<style>
    /* Overlay sombre personnalisé pour tous les modals Bootstrap */
    .custom-modal-backdrop {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(30, 41, 59, 0.38);
        z-index: 1050;
        transition: opacity 0.25s;
        opacity: 1;
        pointer-events: none;
        backdrop-filter: none;
        display: none;
    }

    .modal-backdrop {
        backdrop-filter: none;
        display: none;
    }

    :root {
        --primary-color: #667eea;
        --secondary-color: #764ba2;
        --success-color: #10b981;
        --info-color: #3b82f6;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --card-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        --card-shadow-hover: 0 8px 24px rgba(0, 0, 0, 0.15);
        --border-radius: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Header moderne avec gradient */
    .modern-header {
        background: linear-gradient(135deg, #4169E1 0%, #4e576f 100%);
        border-radius: 20px;
        width: 96%;
        margin-left: 30px;
        padding: 2em;
        margin-bottom: 2em;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.25);
        color: white;
        height:auto;
    }

    .modern-header__row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.4em;
    }

    .modern-header__left {
        display: flex;
        align-items: center;
        gap: 1em;
        min-width: 260px;
    }

    .modern-header h3 {
        font-size: 1.9em;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
    }

    .modern-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5em;
        margin: 0.25em 0 0;
        font-size: 0.95em;
        color: rgba(255, 255, 255, 0.85);
    }

    .modern-breadcrumb span { opacity: 0.7; }

    .modern-header .breadcrumb-link {
        color: white;
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
    }

    .modern-header .breadcrumb-link:hover {
        text-decoration: underline;
        opacity: 0.8;
    }

    .header-icon-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 0.8em;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
        position: relative;
        color: #fff;
    }

    .header-icon-badge i { font-size: 1.9em; }

    .header-info-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        padding: 0.9em 1.4em;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        display: inline-flex;
        flex-direction: column;
        gap: 0.1em;
        color: #fff;
        min-width: 180px;
    }

    .header-info-card .label {
        font-size: 0.85em;
        color: rgba(255, 255, 255, 0.78);
        letter-spacing: 0.3px;
    }

    .header-info-card .value {
        font-size: 1.2em;
        font-weight: 700;
    }

    .modern-header__right { margin-left: auto; }

    @media (max-width: 768px) {
        .modern-header { width: 100%; margin-left: 0; padding: 1.6em; }
        .modern-header__row { gap: 1em; }
        .modern-header__right { width: 100%; }
        .header-info-card { width: 100%; }
    }

    /* Cartes modernes épurées */
    .rubriques_accueil {
        background: white !important;

        border: 5px solid rgba(0, 0, 0, 0.08) !important;
        border-radius: var(--border-radius) !important;
        box-shadow: var(--card-shadow) !important;
        transition: var(--transition) !important;
        cursor: pointer;
        overflow: hidden !important;
        position: relative;
    }

    .rubriques_accueil::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        opacity: 0;
        transition: var(--transition);
    }

    .rubriques_accueil:hover {
        transform: translateY(-4px) !important;
        box-shadow: var(--card-shadow-hover) !important;
        border-color: rgba(102, 126, 234, 0.3) !important;
    }

    .rubriques_accueil:hover::before {
        opacity: 1;
    }

    .rubriques_accueil .card-body {
        border: 4px solid #4169E1;
        padding: 1.5em;
        border-radius: calc(var(--border-radius) - 4px);

    }

    .rubriques_accueil h4 {
        font-size: 1.05rem;
        font-weight: 200;
        color: #1e293b;
        margin-bottom: 0.3em;
    }

    .rubriques_accueil .content-left {
        flex: 1;
    }

    .rubriques_accueil .subtitle {
        font-size: 0.85em;
        color: #64748b;
        margin: 0;
    }

    /* Badges colorés avec icônes */
    .rubriques_accueil .badge {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: var(--transition);
        flex-shrink: 0;
    }

    .rubriques_accueil:hover .badge {
        transform: scale(1.1) rotate(5deg);
    }

    /* Couleurs des badges */
    .badge.bg-label-success {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
    }

    .badge.bg-label-info {
        background-color: rgba(59, 130, 246, 0.15) !important;
        color: #3b82f6 !important;
    }

    .badge.bg-label-primary {
        background-color: rgba(102, 126, 234, 0.15) !important;
        color: #667eea !important;
    }

    .badge.bg-label-warning {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
    }

    .badge.bg-label-danger,
    .badge.bg-label-youtube {
        background-color: rgba(239, 68, 68, 0.15) !important;
        color: #ef4444 !important;
    }

    .badge.bg-label-vimeo {
        background-color: rgba(59, 183, 234, 0.15) !important;
        color: #3bb7ea !important;
    }

    .badge.bg-label-slack {
        background-color: rgba(74, 21, 75, 0.15) !important;
        color: #4a154b !important;
    }

    .badge.bg-label-dark {
        background-color: rgba(30, 41, 59, 0.15) !important;
        color: #1e293b !important;
    }

    .badge.bg-label-instagram {
        background-color: rgba(131, 58, 180, 0.15) !important;
        color: #833ab4 !important;
    }

    .badge.bg-label-reddit {
        background-color: rgba(255, 69, 0, 0.15) !important;
        color: #ff4500 !important;
    }

    .badge.bg-label-linkedin {
        background-color: rgba(0, 119, 181, 0.15) !important;
        color: #0077b5 !important;
    }

    .badge.bg-label-twitter {
        background-color: rgba(29, 161, 242, 0.15) !important;
        color: #1da1f2 !important;
    }

    /* Grille responsive */
    .row.g-4 {
        margin-left: -0.75rem;
        margin-right: -0.75rem;
    }

    .row.g-4 > [class*='col'] {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .modern-header h3 {
            font-size: 1.5em;
        }

        .rubriques_accueil h4 {
            font-size: 0.95rem;
        }

        .rubriques_accueil .badge {
            width: 44px;
            height: 44px;
        }
    }

    /* Barre outils: recherche + favoris */
    .favorites-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 25px 12px;
        background: #fff;
        border: 1px solid rgba(0,0,0,0.08);
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        margin: 0 0 14px 0;
    }
    .favorites-toolbar .input-group-text { background: #f8fafc; }
    .favorites-toolbar .form-control { border-left: 0; }
    .btn-fav-filter.active {
        color: #f59e0b;
        border-color: #f59e0b;
        background: rgba(245,158,11,0.08);
    }

    /* Bouton étoile sur chaque carte */
    .card-fav-btn {
        position: absolute;
        top: 10px;
        right: 12px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255,255,255,0.95);
        border: 1px solid rgba(0,0,0,0.06);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        color: #64748b;
        transition: var(--transition);
    }
    .card-fav-btn:hover { transform: scale(1.06); }
    .card-fav-btn.active { color: #f59e0b; border-color: rgba(245,158,11,0.35); background: rgba(245,158,11,0.08); }

    /* Nouvelle direction visuelle Princ'Evan */
    :root {
        --evan-red: #d71920;
        --evan-red-dark: #a90f16;
        --evan-red-soft: rgba(215, 25, 32, 0.10);
        --evan-ink: #25313d;
    }

    .modern-header {
        width: calc(100% - 32px) !important;
        min-height: 168px;
        margin: 20px 16px 24px !important;
        padding: 34px 38px !important;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 18px !important;
        background:
            radial-gradient(circle at 88% 18%, rgba(255, 255, 255, 0.14), transparent 180px),
            linear-gradient(120deg, #202932 0%, #343d46 58%, #5f2428 100%) !important;
        box-shadow: 0 18px 42px rgba(35, 47, 58, 0.16) !important;
    }

    .header-icon-badge {
        width: 64px;
        height: 64px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 16px;
        background: var(--evan-red) !important;
        box-shadow: 0 12px 26px rgba(215, 25, 32, 0.28);
    }

    .header-icon-badge i {
        font-size: 1.75em;
    }

    .modern-header h3 {
        font-size: 1.75em !important;
        letter-spacing: -0.025em;
        text-shadow: none;
    }

    .header-info-card {
        min-width: 210px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: rgba(255, 255, 255, 0.09);
    }

    .favorites-toolbar {
        margin: 0 16px 18px;
        padding: 14px;
        border: 1px solid #e8ebef;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(35, 47, 58, 0.06);
    }

    .favorites-toolbar .input-group {
        max-width: 520px !important;
    }

    .favorites-toolbar .input-group-text {
        border-color: #dde2e7;
        border-radius: 9px 0 0 9px;
        background: #f7f8fa;
        color: #7a8792;
    }

    .favorites-toolbar .form-control {
        height: 44px;
        border-color: #dde2e7;
        border-radius: 0 9px 9px 0;
        color: var(--evan-ink);
    }

    .favorites-toolbar .form-control:focus {
        border-color: var(--evan-red);
        box-shadow: 0 0 0 3px var(--evan-red-soft);
    }

    .btn-fav-filter {
        height: 44px;
        border-radius: 9px;
    }

    .container-xxl.flex-grow-1.container-p-y {
        max-width: 1560px;
    }

    .container-xxl > .row.mb-4.g-4 {
        width: calc(100% - 32px) !important;
        margin: 0 16px 28px !important;
        padding: 18px 14px 14px !important;
        border: 0 !important;
        border-radius: 16px;
        background: #f7f8fa !important;
        box-shadow: inset 0 0 0 1px #edf0f2;
    }

    .rubriques_accueil {
        min-height: 118px;
        border: 1px solid #e5e9ed !important;
        border-radius: 14px !important;
        background: #fff !important;
        box-shadow: 0 7px 18px rgba(35, 47, 58, 0.055) !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease !important;
        animation: evanCardEnter 0.45s cubic-bezier(0.2, 0.75, 0.25, 1) both;
    }

    .rubriques_accueil::before {
        height: 3px;
        border-radius: 14px 14px 0 0;
        background: var(--evan-red);
        opacity: 1;
        transform: scaleX(0);
        transform-origin: left;
    }

    .rubriques_accueil:hover {
        border-color: rgba(215, 25, 32, 0.22) !important;
        box-shadow: 0 16px 32px rgba(35, 47, 58, 0.12) !important;
        transform: translateY(-5px) !important;
    }

    .rubriques_accueil:hover::before {
        transform: scaleX(1);
    }

    .rubriques_accueil .card-body {
        min-height: 116px;
        display: flex;
        align-items: center;
        border: 0;
        border-radius: 14px;
        padding: 20px 18px 20px 20px;
    }

    .rubriques_accueil h4 {
        margin-bottom: 6px;
        color: #26333d;
        font-size: 1rem;
        font-weight: 700;
    }

    .rubriques_accueil h4 strong {
        font-weight: 750;
    }

    .rubriques_accueil .subtitle {
        color: #7b8791;
        font-size: 0.82rem;
        line-height: 1.35;
    }

    .rubriques_accueil .badge {
        width: 48px;
        height: 48px;
        border: 1px solid transparent;
        border-radius: 12px !important;
    }

    .rubriques_accueil:hover .badge {
        transform: rotate(-4deg) scale(1.06);
    }

    .card-fav-btn {
        top: 8px;
        right: 8px;
        width: 30px;
        height: 30px;
        border-color: #edf0f2;
        box-shadow: 0 4px 12px rgba(35, 47, 58, 0.08);
    }

    .card-fav-btn.active {
        color: var(--evan-red);
        border-color: rgba(215, 25, 32, 0.24);
        background: #fff1f1;
    }

    @keyframes evanCardEnter {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .modern-header {
            width: calc(100% - 24px) !important;
            min-height: auto;
            margin: 12px 12px 18px !important;
            padding: 24px 20px !important;
        }

        .header-icon-badge {
            width: 54px;
            height: 54px;
        }

        .favorites-toolbar {
            align-items: stretch;
            margin: 0 12px 14px;
        }

        .container-xxl > .row.mb-4.g-4 {
            width: calc(100% - 24px) !important;
            margin: 0 12px 20px !important;
            padding: 12px 8px 8px !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .rubriques_accueil {
            animation: none;
        }
    }

    /* Disposition compacte reproduisant le modèle présenté */
    .container-xxl > .row.mb-4.g-4 {
        background: transparent !important;
        box-shadow: none !important;
        padding: 8px 6px 0 !important;
    }

    .container-xxl > .row.mb-4.g-4 > [class*="col"] {
        flex: 0 0 auto;
        width: 25%;
        padding: 8px;
    }

    .rubriques_accueil {
        min-height: 112px;
        border: 0 !important;
        border-radius: 15px !important;
        background: #fff !important;
        box-shadow:
            0 10px 24px rgba(36, 48, 62, 0.12),
            0 2px 5px rgba(36, 48, 62, 0.06) !important;
        animation-duration: 0.35s;
    }

    .rubriques_accueil::before {
        top: auto;
        bottom: 0;
        height: 6px;
        border-radius: 0 0 15px 15px;
        background: #58b8e5;
        opacity: 1;
        transform: none;
        transition: height 0.22s ease, filter 0.22s ease;
    }

    .rubriques_accueil::after {
        position: absolute;
        right: 20px;
        bottom: 13px;
        z-index: 3;
        display: grid;
        width: 30px;
        height: 30px;
        place-items: center;
        border-radius: 50%;
        background: #58b8e5;
        box-shadow: 0 5px 12px rgba(52, 152, 219, 0.22);
        content: "\2192";
        color: #fff;
        font-size: 17px;
        font-weight: 700;
        line-height: 1;
        transition: transform 0.22s ease, background 0.22s ease;
    }

    .rubriques_accueil:hover {
        border: 0 !important;
        box-shadow:
            0 15px 30px rgba(36, 48, 62, 0.16),
            0 3px 8px rgba(36, 48, 62, 0.08) !important;
        transform: translateY(-4px) !important;
    }

    .rubriques_accueil:hover::before {
        height: 7px;
        transform: none;
    }

    .rubriques_accueil:hover::after {
        transform: translateX(3px);
    }

    .rubriques_accueil .card-body {
        min-height: 112px;
        padding: 18px 58px 16px 18px;
    }

    .rubriques_accueil .d-flex {
        width: 100%;
        align-items: center !important;
        flex-wrap: nowrap;
    }

    .rubriques_accueil .content-left {
        min-width: 0;
        order: 2;
        margin-left: 14px;
    }

    .rubriques_accueil h4 {
        margin: 0 0 7px;
        overflow: hidden;
        color: #26364a;
        font-size: 15.5px;
        font-weight: 750;
        line-height: 1.2;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .rubriques_accueil h4 strong {
        font-weight: 750;
    }

    .rubriques_accueil .subtitle {
        overflow: hidden;
        color: #64748b;
        font-size: 12.5px;
        line-height: 1.3;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .rubriques_accueil .badge {
        order: 1;
        width: 64px;
        height: 64px;
        border: 0;
        border-radius: 15px !important;
    }

    .rubriques_accueil .badge i {
        font-size: 31px;
        line-height: 1;
    }

    .rubriques_accueil:hover .badge {
        transform: scale(1.04);
    }

    .rubriques_accueil:has(.bg-label-primary),
    .rubriques_accueil:has(.bg-label-info) {
        --evan-accent: #35b9e6;
    }

    .rubriques_accueil:has(.bg-label-primary)::before,
    .rubriques_accueil:has(.bg-label-primary)::after,
    .rubriques_accueil:has(.bg-label-info)::before,
    .rubriques_accueil:has(.bg-label-info)::after {
        background: #35b9e6;
    }

    .rubriques_accueil:has(.bg-label-success),
    .rubriques_accueil:has(.bg-label-vimeo) {
        --evan-accent: #23c596;
    }

    .rubriques_accueil:has(.bg-label-success)::before,
    .rubriques_accueil:has(.bg-label-success)::after,
    .rubriques_accueil:has(.bg-label-vimeo)::before,
    .rubriques_accueil:has(.bg-label-vimeo)::after {
        background: #23c596;
    }

    .rubriques_accueil:has(.bg-label-warning) {
        --evan-accent: #f59e42;
    }

    .rubriques_accueil:has(.bg-label-warning)::before,
    .rubriques_accueil:has(.bg-label-warning)::after {
        background: #f59e42;
    }

    .rubriques_accueil:has(.bg-label-danger),
    .rubriques_accueil:has(.bg-label-youtube),
    .rubriques_accueil:has(.bg-label-reddit) {
        --evan-accent: #ff8a48;
    }

    .rubriques_accueil:has(.bg-label-danger)::before,
    .rubriques_accueil:has(.bg-label-danger)::after,
    .rubriques_accueil:has(.bg-label-youtube)::before,
    .rubriques_accueil:has(.bg-label-youtube)::after,
    .rubriques_accueil:has(.bg-label-reddit)::before,
    .rubriques_accueil:has(.bg-label-reddit)::after {
        background: #ff8a48;
    }

    .rubriques_accueil:has(.bg-label-slack),
    .rubriques_accueil:has(.bg-label-instagram),
    .rubriques_accueil:has(.bg-label-twitter),
    .rubriques_accueil:has(.bg-label-linkedin) {
        --evan-accent: #7957ed;
    }

    .rubriques_accueil:has(.bg-label-slack)::before,
    .rubriques_accueil:has(.bg-label-slack)::after,
    .rubriques_accueil:has(.bg-label-instagram)::before,
    .rubriques_accueil:has(.bg-label-instagram)::after,
    .rubriques_accueil:has(.bg-label-twitter)::before,
    .rubriques_accueil:has(.bg-label-twitter)::after,
    .rubriques_accueil:has(.bg-label-linkedin)::before,
    .rubriques_accueil:has(.bg-label-linkedin)::after {
        background: #7957ed;
    }

    .rubriques_accueil:has(.bg-label-dark)::before,
    .rubriques_accueil:has(.bg-label-dark)::after {
        background: #64748b;
    }

    .card-fav-btn {
        display: none;
    }

    @media (max-width: 1200px) {
        .container-xxl > .row.mb-4.g-4 > [class*="col"] {
            width: 33.333333%;
        }
    }

    @media (max-width: 900px) {
        .container-xxl > .row.mb-4.g-4 > [class*="col"] {
            width: 50%;
        }
    }

    @media (max-width: 576px) {
        .container-xxl > .row.mb-4.g-4 > [class*="col"] {
            width: 100%;
        }
    }

    /* Vue maître/détail : liste des paramètres à gauche, page à droite */
    .param-master-detail {
        display: grid;
        grid-template-columns: 300px minmax(0, 1fr);
        gap: 18px;
        margin: 0 16px 28px;
        align-items: start;
    }

    .param-master-list {
        height: calc(100vh - 250px);
        min-height: 520px;
        max-height: 820px;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 10px;
        border: 1px solid #edf0f3;
        border-radius: 16px;
        background: #f7f8fa;
        scrollbar-width: thin;
        scrollbar-color: #ccd4dc transparent;
    }

    .param-master-list.row {
        width: auto !important;
        margin: 0 !important;
        display: block;
    }

    .param-master-list > [class*="col"] {
        width: 100% !important;
        padding: 4px 0 !important;
    }

    .param-master-list .rubriques_accueil {
        min-height: 74px;
        border: 1px solid #edf0f3 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 12px rgba(35, 47, 58, 0.06) !important;
    }

    .param-master-list .rubriques_accueil .card-body {
        min-height: 72px;
        padding: 11px 42px 10px 12px;
    }

    .param-master-list .rubriques_accueil .badge {
        width: 48px;
        height: 48px;
        border-radius: 10px !important;
    }

    .param-master-list .rubriques_accueil .badge i {
        font-size: 23px;
    }

    .param-master-list .rubriques_accueil h4 {
        margin-bottom: 3px;
        font-size: 13.5px;
    }

    .param-master-list .rubriques_accueil .subtitle {
        font-size: 11.5px;
    }

    .param-master-list .rubriques_accueil::before {
        top: 0;
        bottom: auto;
        left: 0;
        width: 4px;
        height: 100%;
        border-radius: 12px 0 0 12px;
        transform: none;
    }

    .param-master-list .rubriques_accueil::after {
        right: 11px;
        bottom: 50%;
        width: 26px;
        height: 26px;
        font-size: 14px;
        transform: translateY(50%);
    }

    .param-master-list .rubriques_accueil:hover::after {
        transform: translateY(50%) translateX(2px);
    }

    .param-master-list .rubriques_accueil.is-param-active {
        border-color: rgba(215, 25, 32, 0.22) !important;
        background: #fff8f8 !important;
        box-shadow: 0 7px 18px rgba(215, 25, 32, 0.10) !important;
    }

    .param-detail-pane {
        min-width: 0;
        min-height: calc(100vh - 250px);
        overflow: hidden;
        border: 1px solid #e9edf1;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 28px rgba(35, 47, 58, 0.08);
    }

    .param-detail-placeholder {
        min-height: calc(100vh - 252px);
        display: grid;
        place-items: center;
        padding: 40px;
        text-align: center;
        color: #84919d;
        background:
            radial-gradient(circle at 50% 46%, rgba(215, 25, 32, 0.05), transparent 180px),
            #fff;
    }

    .param-detail-placeholder i {
        display: block;
        margin-bottom: 14px;
        color: #bcc5ce;
        font-size: 42px;
    }

    .param-detail-pane.is-loading {
        position: relative;
    }

    .param-detail-pane.is-loading::after {
        position: absolute;
        inset: 0;
        z-index: 20;
        display: grid;
        place-items: center;
        content: "Chargement...";
        background: rgba(255, 255, 255, 0.82);
        color: #66758a;
        font-weight: 700;
        backdrop-filter: blur(2px);
    }

    @media (max-width: 1100px) {
        .param-master-detail {
            grid-template-columns: 250px minmax(0, 1fr);
        }
    }

    @media (max-width: 760px) {
        .param-master-detail {
            display: block;
            margin: 0 12px 20px;
        }

        .param-master-list {
            height: auto;
            max-height: 280px;
            min-height: 0;
            margin-bottom: 12px;
        }

        .param-detail-pane,
        .param-detail-placeholder {
            min-height: 420px;
        }
    }

    /* Rendu compact inspiré de la maquette maître/détail */
    .modern-header {
        display: none;
    }

    .favorites-toolbar {
        display: none;
    }

    .param-master-detail {
        grid-template-columns: 285px minmax(0, 1fr);
        gap: 16px;
        margin: 18px 16px 24px;
    }

    .param-master-list {
        height: 390px;
        min-height: 390px;
        max-height: 390px;
        padding: 14px 12px 12px;
        border: 1px solid #e6eaf0;
        border-radius: 18px;
        background: #f8fbff;
    }

    .param-master-list::before {
        display: block;
        margin: 4px 8px 10px;
        content: "CHOISIR UN PARAMÈTRE";
        color: #66758a;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.09em;
    }

    .param-master-list > [class*="col"] {
        padding: 4px 0 !important;
    }

    .param-master-list .rubriques_accueil {
        min-height: 86px;
        border: 1px solid #edf1f5 !important;
        border-radius: 12px !important;
        background: #fff !important;
        box-shadow: 0 5px 12px rgba(35, 47, 58, 0.06) !important;
    }

    .param-master-list .rubriques_accueil .card-body {
        min-height: 84px;
        padding: 12px 38px 11px 12px;
    }

    .param-master-list .rubriques_accueil .badge {
        width: 50px;
        height: 50px;
        border-radius: 50% !important;
    }

    .param-master-list .rubriques_accueil .badge i {
        font-size: 24px;
    }

    .param-master-list .rubriques_accueil h4 {
        font-size: 13.5px;
        white-space: normal;
    }

    .param-master-list .rubriques_accueil .subtitle {
        font-size: 11.5px;
        white-space: normal;
    }

    .param-master-list .rubriques_accueil::before {
        display: none;
    }

    .param-master-list .rubriques_accueil::after {
        right: 10px;
        bottom: 50%;
        width: 24px;
        height: 24px;
        background: transparent;
        box-shadow: none;
        color: #66758a;
        content: "\203A";
        font-size: 27px;
        transform: translateY(50%);
    }

    .param-master-list .rubriques_accueil:hover::after {
        color: #d71920;
        transform: translateY(50%) translateX(2px);
    }

    .param-master-list .rubriques_accueil.is-param-active {
        border-color: #bfead3 !important;
        background: #fff !important;
        box-shadow: 0 7px 16px rgba(35, 47, 58, 0.09) !important;
    }

    .param-detail-pane {
        min-height: 390px;
        height: 390px;
        border: 1px solid #e6eaf0;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(35, 47, 58, 0.055);
    }

    .param-detail-placeholder {
        min-height: 388px;
        display: block;
        padding: 16px 24px;
        text-align: left;
        background: #fff;
    }

    .param-detail-placeholder i {
        display: none;
    }

    .param-detail-placeholder > div::before {
        display: flex;
        height: 70px;
        align-items: center;
        margin-bottom: 18px;
        padding: 0 28px;
        border: 1px solid #a7dfb8;
        border-radius: 14px;
        background: #f1fbf5;
        content: "Sélectionnez un paramètre";
        color: #198754;
        font-size: 16px;
        font-weight: 750;
    }

    .param-detail-placeholder > div {
        position: relative;
        color: #26364a;
    }

    .param-detail-placeholder strong {
        display: block;
        margin-bottom: 7px;
        color: #26364a;
        font-size: 16px;
    }

    .param-detail-placeholder strong::after {
        content: "";
    }

    .param-detail-placeholder .mt-2 {
        color: #8a96a3;
        font-size: 13px;
    }

    @media (max-width: 760px) {
        .param-master-detail {
            display: block;
            margin: 12px;
        }

        .param-master-list {
            height: 260px;
            min-height: 260px;
            max-height: 260px;
            margin-bottom: 12px;
        }

        .param-detail-pane,
        .param-detail-placeholder {
            height: auto;
            min-height: 420px;
        }
    }

    /* Reproduction fidèle de la barre latérale compacte */
    .param-master-detail {
        grid-template-columns: 230px minmax(0, 1fr);
        gap: 14px;
        margin: 18px 0 24px 12px;
    }

    .param-master-list {
        width: 230px;
        height: 390px;
        min-height: 390px;
        max-height: 390px;
        padding: 27px 12px 12px;
        border: 0;
        border-radius: 0 18px 18px 0;
        background: #fff;
        box-shadow: 10px 10px 28px rgba(35, 47, 58, 0.10);
    }

    .param-master-list::before {
        height: 31px;
        margin: 0 0 10px;
        align-content: center;
        padding: 0 13px;
        color: #66758a;
        font-size: 12px;
        font-weight: 850;
        letter-spacing: 0.095em;
    }

    .param-master-list > [class*="col"] {
        padding: 4px 0 !important;
    }

    .param-master-list .rubriques_accueil {
        min-height: 86px;
        border: 1px solid #edf0f4 !important;
        border-radius: 13px !important;
        background: #fff !important;
        box-shadow: 0 5px 12px rgba(35, 47, 58, 0.065) !important;
    }

    .param-master-list .rubriques_accueil .card-body {
        min-height: 84px;
        padding: 12px 34px 11px 12px;
    }

    .param-master-list .rubriques_accueil .content-left {
        margin-left: 12px;
    }

    .param-master-list .rubriques_accueil .badge {
        width: 50px;
        height: 50px;
        border: 0;
        border-radius: 50% !important;
    }

    .param-master-list .rubriques_accueil .badge i {
        font-size: 23px;
    }

    .param-master-list .rubriques_accueil h4 {
        max-width: 105px;
        margin: 0 0 4px;
        color: #26364a;
        font-size: 13.5px;
        line-height: 1.18;
        white-space: normal;
    }

    .param-master-list .rubriques_accueil .subtitle {
        max-width: 105px;
        color: #8794a3;
        font-size: 11.5px;
        line-height: 1.28;
        white-space: normal;
    }

    .param-master-list .rubriques_accueil::before {
        display: none;
    }

    .param-master-list .rubriques_accueil::after {
        right: 11px;
        bottom: 50%;
        width: 20px;
        height: 20px;
        background: transparent;
        box-shadow: none;
        color: #66758a;
        content: "\203A";
        font-size: 29px;
        transform: translateY(50%);
    }

    .param-master-list .rubriques_accueil.is-param-active {
        border-color: #d1d6dc !important;
        background: #fff !important;
        box-shadow: 0 7px 16px rgba(35, 47, 58, 0.09) !important;
    }

    .param-master-list .rubriques_accueil.is-param-active::after {
        color: #26364a;
    }

    .param-detail-pane {
        height: 390px;
        min-height: 390px;
        border-radius: 18px;
    }

    @media (max-width: 760px) {
        .param-master-detail {
            grid-template-columns: 1fr;
            margin: 12px;
        }

        .param-master-list {
            width: 100%;
            border-radius: 16px;
        }
    }

    /* Rubriques : navigation latérale lisible et cohérente */
    .param-master-detail {
        grid-template-columns: 320px minmax(0, 1fr);
        gap: 18px;
        margin: 18px 16px 24px 0;
    }

    .param-master-list {
        box-sizing: border-box;
        width: 320px;
        height: min(610px, calc(100vh - 150px));
        min-height: 390px;
        max-height: 700px;
        padding: 22px 12px 14px;
        border: 1px solid #dfe7f3;
        border-radius: 0 18px 18px 0;
        background: #fff;
        box-shadow: 0 8px 24px rgba(19, 43, 82, 0.06);
    }

    .param-master-list::before {
        height: auto;
        margin: 2px 10px 14px;
        padding: 0;
        color: #71809a;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.1em;
        line-height: 1.3;
    }

    .param-master-list > [class*="col"] {
        padding: 4px 0 !important;
    }

    .param-master-list .rubriques_accueil,
    .param-master-list .rubriques_accueil:hover,
    .param-master-list .rubriques_accueil.is-param-active {
        box-sizing: border-box;
        min-height: 86px;
        border: 1px solid #e8edf4 !important;
        border-radius: 13px !important;
        background: #fff !important;
        box-shadow: 0 4px 11px rgba(17, 42, 82, 0.06) !important;
        transform: none !important;
    }

    .param-master-list .rubriques_accueil:hover {
        border-color: #c9d9f4 !important;
        background: #f7faff !important;
        box-shadow: 0 7px 16px rgba(18, 65, 139, 0.09) !important;
    }

    .param-master-list .rubriques_accueil.is-param-active {
        border-color: #c9d9f4 !important;
        background: #f2f6ff !important;
        box-shadow: 0 5px 14px rgba(18, 65, 139, 0.11) !important;
    }

    .param-master-list .rubriques_accueil .card-body {
        box-sizing: border-box;
        min-height: 84px;
        padding: 12px 36px 12px 13px;
    }

    .param-master-list .rubriques_accueil .content-left {
        min-width: 0;
        margin-left: 13px;
    }

    .param-master-list .rubriques_accueil h4,
    .param-master-list .rubriques_accueil h4 strong {
        max-width: 180px;
        margin: 0 0 4px;
        color: #26364a;
        font-family: inherit;
        font-size: 14px;
        font-weight: 750;
        line-height: 1.2;
        white-space: normal;
    }

    .param-master-list .rubriques_accueil .subtitle {
        max-width: 180px;
        margin: 0;
        color: #71809a;
        font-family: inherit;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.25;
        white-space: normal;
    }

    .param-master-list .rubriques_accueil .badge {
        width: 50px;
        height: 50px;
        flex: 0 0 50px;
        border: 0;
        border-radius: 50% !important;
        transition: none;
    }

    .param-master-list .rubriques_accueil:hover .badge {
        transform: none;
    }

    .param-master-list .rubriques_accueil::before {
        display: none;
    }

    .param-master-list .rubriques_accueil::after {
        right: 12px;
        bottom: 50%;
        width: 20px;
        height: 24px;
        background: transparent !important;
        box-shadow: none !important;
        color: #26364a !important;
        content: "\203A";
        font-size: 28px;
        font-weight: 500;
        transform: translateY(50%);
    }

    .param-master-list .rubriques_accueil:hover::after,
    .param-master-list .rubriques_accueil.is-param-active::after {
        color: #0b2454 !important;
        transform: translateY(50%);
    }

    .param-detail-placeholder {
        display: flex;
        min-height: 388px;
        flex-direction: column;
        gap: 18px;
        padding: 22px;
        background: #fff;
        text-align: left;
    }

    .param-detail-placeholder > div::before {
        display: none;
        content: none;
    }

    .param-empty-banner {
        display: flex;
        min-height: 66px;
        align-items: center;
        gap: 13px;
        padding: 12px 18px;
        border: 1px solid #b8e4cf;
        border-radius: 13px;
        background: #effbf5;
        color: #177d5a;
        font-size: 15px;
        font-weight: 700;
    }

    .param-empty-banner__icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 11px;
        background: #fff;
        color: #18b675;
        font-size: 20px;
    }

    .param-empty-banner__icon i,
    .param-empty-state__icon i {
        display: inline-block;
        margin: 0;
        color: inherit;
        font-size: inherit;
        line-height: 1;
    }

    .param-empty-state {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 18px;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        background:
            radial-gradient(circle at 50% 25%, rgba(18, 100, 233, 0.06), transparent 180px),
            #fff;
        text-align: center;
    }

    .param-empty-state__icon {
        display: grid;
        width: 64px;
        height: 64px;
        margin-bottom: 15px;
        place-items: center;
        border: 1px solid #dfe9f8;
        border-radius: 18px;
        background: #f2f6ff;
        color: #5279b8;
        font-size: 30px;
    }

    .param-empty-state__eyebrow {
        margin-bottom: 7px;
        color: #71809a;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .param-empty-state strong {
        margin: 0 0 7px;
        color: #26364a;
        font-size: 19px;
        font-weight: 800;
    }

    .param-empty-state p {
        max-width: 420px;
        margin: 0;
        color: #7c8998;
        font-size: 13px;
        line-height: 1.55;
    }

    @media (max-width: 760px) {
        .param-master-detail {
            grid-template-columns: minmax(0, 1fr);
            margin: 12px;
        }

        .param-master-list {
            width: 100%;
            height: 280px;
            min-height: 0;
            max-height: 280px;
            border-radius: 16px;
        }
    }

    .param-master-list > [class*="col"] {
        margin-top: 8px !important;
        padding-top: 3px !important;
        padding-bottom: 3px !important;
    }
</style>
    @php
        $profil_pd = session()->get('userdata')['user_profil'] ?? '';
        $rubriques_pd = [
            'Médicaments' => [
                ['page' => 'ajouter_produit_pharmaceutique', 'titre' => 'Médicaments', 'detail' => 'Ajouter, lier aux pathologies', 'icone' => 'pill'],
                ['page' => 'prix_produits_pharmaceutiques', 'titre' => 'Prix des médicaments', 'detail' => 'Consulter et modifier les prix', 'icone' => 'currency-dollar'],
            ],
            'Bons et facturation' => [
                ['page' => 'supprimer_bon', 'titre' => 'Supprimer un bon', 'detail' => 'Bons et prises en charge', 'icone' => 'trash-x', 'sensible' => true],
                ['page' => 'restauration_bon', 'titre' => 'Restaurer un bon', 'detail' => 'Bons annulés', 'icone' => 'arrow-back-up'],
                ['page' => 'annule_facturation_mensuelle', 'titre' => 'Annuler une facturation', 'detail' => 'Facturation mensuelle', 'icone' => 'file-x', 'sensible' => true, 'visible' => $profil_pd == '7'],
            ],
            'Prestataires et réseau' => [
                ['page' => 'creer_prestataire', 'titre' => 'Créer un prestataire', 'detail' => 'Nouveau prestataire de soins', 'icone' => 'building-hospital'],
                ['page' => 'enregistrer_tarif_prestataire', 'titre' => 'Tarifs', 'detail' => 'Prestataires et clients', 'icone' => 'barcode'],
                ['page' => 'reseau_dedie', 'titre' => 'Réseau de soins', 'detail' => 'Dédié ou non dédié', 'icone' => 'share-3', 'visible' => false],
                ['page' => 'edition_reseau_soins', 'titre' => 'Imprimer le réseau', 'detail' => 'Réseau de soins en PDF', 'icone' => 'printer', 'visible' => false],
                ['formulaire' => 'creation_agence_optique', 'titre' => 'Créer une agence optique', 'detail' => 'Agence d\'opticien', 'icone' => 'eyeglass', 'visible' => false],
            ],
            'Référentiels' => [
                ['page' => 'ajouter_medecin_clinique', 'titre' => 'Créer un examen', 'detail' => 'Analyses et imagerie', 'icone' => 'test-pipe', 'visible' => $profil_pd < '8'],
                ['page' => 'ajouter_medecin_duplique', 'titre' => 'Créer une garantie', 'detail' => 'Garanties des contrats', 'icone' => 'shield-check', 'visible' => $profil_pd < '8'],
            ],
            'Administration' => [
                ['page' => 'creer_utilisateurs', 'titre' => 'Utilisateurs', 'detail' => 'Créer et gérer les accès', 'icone' => 'user-cog', 'visible' => $profil_pd == '7'],
            ],
        ];
        // Entrées visibles pour ce profil ; une rubrique vide disparaît de l'en-tête et de la liste
        $rubriques_pd = array_filter(array_map(
            fn ($liens) => array_filter($liens, fn ($l) => $l['visible'] ?? true),
            $rubriques_pd
        ));
    @endphp
<div class="container-xxl flex-grow-1 container-p-y param-divers">
    {{-- En-tête propre à la page : titre, index des rubriques (filtre la liste) et rappel du paramètre ouvert --}}
    <header class="pd-entete">
        <div class="pd-entete-titre">
            <ol class="pd-ariane" aria-label="Fil d'Ariane">
                <li><a href="javascript:void(0);" onclick="appelle_page('accueil')">Accueil</a></li>
                <li aria-current="page">Paramétrage</li>
            </ol>
            <h1>Paramètres divers</h1>
            <div class="pd-index" role="group" aria-label="Filtrer la liste par rubrique">
                <button type="button" class="pd-index-lien est-choisi" data-rubrique="" aria-pressed="true">Tout <span>{{ array_sum(array_map('count', $rubriques_pd)) }}</span></button>
                @foreach($rubriques_pd as $groupe => $liens)
                    <button type="button" class="pd-index-lien" data-rubrique="{{ $loop->index }}" aria-pressed="false">{{ $groupe }} <span>{{ count($liens) }}</span></button>
                @endforeach
            </div>
        </div>
        <div class="pd-ouvert" id="pd_ouvert" aria-live="polite">
            <i class="ti ti-adjustments-horizontal" aria-hidden="true"></i>
            <div>
                <small>Aucun paramètre ouvert</small>
                <strong>Choisissez dans la liste</strong>
                <p>Le paramètre s'ouvre sans quitter la page.</p>
            </div>
        </div>
    </header>

    {{-- <div class="row mb-3">
        <div class="col-12" style="text-align: right;">
            <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" data-bs-toggle="modal" data-bs-target="#modalCreationGarantie" type="button" class="btn btn-success waves-effect waves-light ms-2">
                <i class='menu-icon tf-icons ti ti-pill'></i> Créer une garantie
            </button>
            <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" data-bs-toggle="modal" data-bs-target="#modalCreationExamen" type="button" class="btn btn-info waves-effect waves-light ms-2">
                <i class='menu-icon tf-icons ti ti-pill'></i> Créer un examen
            </button>
        </div>
    </div> --}}
    <!-- Grille des cartes moderne -->
    {{-- <div class="favorites-toolbar" id="param_toolbar">
        <div class="input-group" style="max-width: 460px;">
            <span class="input-group-text"><i class="ti ti-search"></i></span>
            <input type="text" class="form-control" id="param_search_input" placeholder="Rechercher une action… (ex: Médicaments, Prix)" autocomplete="off">
        </div>
        <div class="d-flex align-items-center" style="gap:10px;">
            <button type="button" class="btn btn-sm btn-outline-warning btn-fav-filter" id="toggle_favorites_filter" title="Afficher uniquement vos favoris">
                <i class="ti ti-star"></i>
                <span class="d-none d-sm-inline">Favoris</span>
            </button>
            <small class="text-muted" id="search_result_count"></small>
        </div>
    </div> --}}

<div class="row mb-4 g-4">


<!-- Modal Prime Adherents -->
<div class="modal fade" id="modal_prime_adherents" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Prime des adhérents</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal_prime_adherents_body">
                <div class="text-center">Chargement...</div>
            </div>
        </div>
    </div>
</div>

<script>
// Overlay sombre sur ouverture de modal Bootstrap (effet pro)
function showCustomModalBackdrop() {
    if (!$('.custom-modal-backdrop').length) {
        $('body').append('<div class="custom-modal-backdrop"></div>');
        setTimeout(function(){ $('.custom-modal-backdrop').css('opacity', 1); }, 10);
    }
}
function hideCustomModalBackdrop() {
    $('.custom-modal-backdrop').css('opacity', 0);
    setTimeout(function(){ $('.custom-modal-backdrop').remove(); }, 250);
}
$(document).on('show.bs.modal', '.modal', function () {
    showCustomModalBackdrop();
});
$(document).on('hidden.bs.modal', '.modal', function () {
    // Si aucun autre modal n'est ouvert, on retire l'overlay
    if ($('.modal.show').length === 0) hideCustomModalBackdrop();
});
function appelle_modal_prime_adherents(){
        $('#modal_prime_adherents').modal('show');
        // load content via AJAX
        var url = $('#action_appelle_page').val();
        $.post(url, { page: 'prime_adherents', id: '', background: '' }, function(data){
            try{
                $('#modal_prime_adherents_body').html(data);
                // Init Select2 for selects inside the modal (use dropdownParent)
                setTimeout(function(){
                    try{
                    if($.fn.select2){
                        $('#modal_prime_adherents_body').find('select.select2').each(function(){
                        var $s = $(this);
                        if($s.hasClass('select2-hidden-accessible')){ try{ $s.select2('destroy'); }catch(e){}
                        }
                        $s.select2({ width: '100%', dropdownParent: $('#modal_prime_adherents') });
                        });
                    }
                    }catch(e){ console.error('init select2 modal prime', e); }
                }, 50);
            }catch(e){
                console.error('Erreur injection modal prime_adherents', e, data);
                $('#modal_prime_adherents_body').html('<div class="alert alert-danger">Erreur lors du chargement.</div>');
            }
        }).fail(function(xhr){
                console.error('AJAX fail', xhr);
                $('#modal_prime_adherents_body').html('<div class="alert alert-danger">Erreur réseau lors du chargement.</div>');
        }).always(function(){
                $('#loader_logo').hide();
        });
}
</script>

<script>
// Favoris + Recherche instantanée pour les cartes .rubriques_accueil
$(function(){
    var STORAGE_KEYS = {
        favs: 'param_cards_favorites',
        search: 'param_cards_search',
        favOnly: 'param_cards_fav_only'
    };

    var $grid = $('.row.mb-4.g-4').first();
    var $cards = $grid.find('.card.rubriques_accueil');

    function slugify(str){
        return (str||'').toString().toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g,'-').replace(/(^-|-$)/g,'');
    }

    function getFavorites(){
        try { return JSON.parse(localStorage.getItem(STORAGE_KEYS.favs)||'[]'); } catch(e){ return []; }
    }
    function setFavorites(list){
        try { localStorage.setItem(STORAGE_KEYS.favs, JSON.stringify(list||[])); } catch(e){}
    }
    function isFavorite(key){
        var favs = getFavorites();
        return favs.indexOf(key) !== -1;
    }
    function toggleFavorite(key){
        var favs = getFavorites();
        var idx = favs.indexOf(key);
        if(idx === -1) favs.push(key); else favs.splice(idx,1);
        setFavorites(favs);
    }

    function attachFavButton($card, key){
        if($card.find('.card-fav-btn').length) return;
        var $btn = $('<button/>', {
            'class':'card-fav-btn', 'type':'button', 'title':'Ajouter aux favoris'
        }).append($('<i/>', { 'class': isFavorite(key)?'ti ti-star-filled':'ti ti-star' }));

        if(isFavorite(key)) $btn.addClass('active');

        $btn.on('click', function(e){
            e.stopPropagation();
            toggleFavorite(key);
            var active = isFavorite(key);
            $btn.toggleClass('active', active);
            $btn.find('i').attr('class', active? 'ti ti-star-filled' : 'ti ti-star');
            $card.toggleClass('is-favorite', active);
            applyFilters();
        });
        $card.append($btn);
    }

    function initCardMeta(){
        $cards.each(function(){
            var $c = $(this);
            var title = ($c.find('.content-left h4').text()||'').trim();
            var subtitle = ($c.find('.content-left .subtitle').text()||'').trim();
            var key = $c.attr('data-key');
            if(!key){ key = slugify(title+'-'+subtitle); $c.attr('data-key', key); }
            $c.attr('data-title', title.toLowerCase());
            $c.attr('data-subtitle', subtitle.toLowerCase());
            $c.toggleClass('is-favorite', isFavorite(key));
            attachFavButton($c, key);
        });
    }

    function applyFilters(){
        var term = ($.trim($('#param_search_input').val()||'').toLowerCase());
        var favOnly = $('#toggle_favorites_filter').hasClass('active');
        var visible = 0;
        $cards.each(function(){
            var $c = $(this);
            var key = $c.attr('data-key');
            var match = true;
            if(favOnly && !isFavorite(key)) match = false;
            if(term){
                var t = ($c.attr('data-title')||'');
                var s = ($c.attr('data-subtitle')||'');
                match = match && (t.indexOf(term) !== -1 || s.indexOf(term) !== -1);
            }
            var $col = $c.closest("[class*='col']");
            $col.toggle(!!match);
            if(match) visible++;
        });
        $('#search_result_count').text(visible + ' affiché(s)');
    }

    function restoreState(){
        var term = localStorage.getItem(STORAGE_KEYS.search) || '';
        var favOnly = (localStorage.getItem(STORAGE_KEYS.favOnly) === '1');
        if(term) $('#param_search_input').val(term);
        $('#toggle_favorites_filter').toggleClass('active', favOnly);
    }

    function persistState(){
        var term = $('#param_search_input').val()||'';
        var favOnly = $('#toggle_favorites_filter').hasClass('active');
        try {
            localStorage.setItem(STORAGE_KEYS.search, term);
            localStorage.setItem(STORAGE_KEYS.favOnly, favOnly? '1':'0');
        } catch(e){}
    }

    // Init
    initCardMeta();
    restoreState();
    applyFilters();
    $cards.each(function(index){
        $(this).css('animation-delay', Math.min(index * 35, 420) + 'ms');
    });

    // Présentation maître/détail pour les paramètres système
    if (!$grid.closest('.param-master-detail').length) {
        var $masterDetail = $('<div/>', {'class': 'param-master-detail'});
        var $detailPane = $('<div/>', {
            'class': 'param-detail-pane',
            'id': 'param_detail_content'
        }).html(
            '<div class="param-detail-placeholder">' +
                '<div class="param-empty-banner">' +
                    '<span class="param-empty-banner__icon"><i class="ti ti-check"></i></span>' +
                    '<span>Espace de paramétrage</span>' +
                '</div>' +
                '<div class="param-empty-state">' +
                    '<span class="param-empty-state__icon"><i class="ti ti-adjustments-horizontal"></i></span>' +
                    '<span class="param-empty-state__eyebrow">Paramètres système</span>' +
                    '<strong>Choisissez une rubrique</strong>' +
                    '<p>Sélectionnez une action dans la liste à gauche pour afficher les options correspondantes.</p>' +
                '</div>' +
            '</div>'
        );

        $grid.addClass('param-master-list');
        $grid.before($masterDetail);
        $masterDetail.append($grid).append($detailPane);
    }

    $cards.each(function(){
        var $card = $(this);
        var onclick = $card.attr('onclick') || '';
        var pageMatch = onclick.match(/appelle_page\(['"]([^'"]+)['"]/);
        if (pageMatch) {
            $card.attr('data-param-page', pageMatch[1]);
            $card.removeAttr('onclick');
            $card.addClass('param-nav-card');
        }
    });

    if (!$cards.filter('.is-param-active').length) {
        $cards.first().addClass('is-param-active');
    }

    function synchronizeParamMasterDetailHeight($detail) {
        var detail = $detail[0];
        var masterList = $detail.closest('.param-master-detail').find('.param-master-list')[0];
        if (!detail || !masterList) return;

        var previousObserver = $(window).data('paramMasterDetailResizeObserver');
        if (previousObserver) {
            previousObserver.disconnect();
            $(window).removeData('paramMasterDetailResizeObserver');
        }

        function clearInlineHeight(element) {
            element.style.removeProperty('height');
            element.style.removeProperty('min-height');
            element.style.removeProperty('max-height');
            element.style.removeProperty('box-sizing');
        }

        function applyHeight() {
            if (window.innerWidth <= 760) {
                clearInlineHeight(detail);
                clearInlineHeight(masterList);
                detail.style.removeProperty('overflow');
                return;
            }

            var detailTop = detail.getBoundingClientRect().top;
            var contentBottom = 0;
            Array.prototype.forEach.call(detail.children, function(child) {
                if (child.tagName === 'STYLE' || child.tagName === 'SCRIPT') return;

                var bounds = child.getBoundingClientRect();
                var overflowHeight = Math.max(0, child.scrollHeight - child.clientHeight);
                contentBottom = Math.max(contentBottom, bounds.bottom - detailTop + overflowHeight);
            });

            var borderBottom = parseFloat(window.getComputedStyle(detail).borderBottomWidth) || 0;
            var height = Math.max(390, Math.ceil(contentBottom + borderBottom));

            [detail, masterList].forEach(function(element) {
                element.style.boxSizing = 'border-box';
                element.style.height = height + 'px';
                element.style.minHeight = height + 'px';
                element.style.maxHeight = 'none';
            });
            detail.style.overflow = 'visible';
        }

        applyHeight();

        if (window.ResizeObserver) {
            var observer = new ResizeObserver(function() {
                window.requestAnimationFrame(applyHeight);
            });
            Array.prototype.forEach.call(detail.children, function(child) {
                if (child.tagName !== 'STYLE' && child.tagName !== 'SCRIPT') {
                    observer.observe(child);
                }
            });
            $(window).data('paramMasterDetailResizeObserver', observer);
        }
    }

    $(window).off('resize.paramMasterDetailHeight').on('resize.paramMasterDetailHeight', function() {
        synchronizeParamMasterDetailHeight($('#param_detail_content'));
    });
    synchronizeParamMasterDetailHeight($('#param_detail_content'));

    $(document).off('click.paramMasterDetail', '.param-nav-card');
    $(document).on('click.paramMasterDetail', '.param-nav-card', function(){
        var $card = $(this);
        var page = $card.attr('data-param-page');
        if (!page) return;

        $cards.removeClass('is-param-active');
        $card.addClass('is-param-active');

        var $detail = $('#param_detail_content');
        $detail.addClass('is-loading');

        var url = $('#action_appelle_page').val();
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                page: page,
                id: '',
                background: ''
            },
            success: function(response){
                $detail.html(response);
                $detail.removeClass('is-loading');
                if (typeof window.initializeFormSelects === 'function') {
                    window.initializeFormSelects($detail[0]);
                }
                $detail[0].scrollTop = 0;
                synchronizeParamMasterDetailHeight($detail);
            },
            error: function(){
                $detail.removeClass('is-loading').html(
                    '<div class="param-detail-placeholder">' +
                        '<div class="param-empty-banner">' +
                            '<span class="param-empty-banner__icon"><i class="ti ti-alert-triangle"></i></span>' +
                            '<span>Le contenu demandé n’a pas pu être chargé.</span>' +
                        '</div>' +
                        '<div class="param-empty-state">' +
                            '<span class="param-empty-state__icon"><i class="ti ti-refresh-alert"></i></span>' +
                            '<strong>Chargement interrompu</strong>' +
                            '<p>Veuillez réessayer en sélectionnant à nouveau cette rubrique.</p>' +
                        '</div>' +
                    '</div>'
                );
                synchronizeParamMasterDetailHeight($detail);
            }
        });
    });

    // Bindings
    $('#param_search_input').on('input', function(){
        persistState();
        applyFilters();
    });
    $('#toggle_favorites_filter').on('click', function(){
        $(this).toggleClass('active');
        persistState();
        applyFilters();
    });
});
</script>
        {{-- Liste groupée des paramètres (vue maître/détail construite par le script ci-dessus). --}}

        <div class="col-12 pd-recherche">
            <label for="pd_recherche" class="visually-hidden">Rechercher un paramètre</label>
            <i class="ti ti-search" aria-hidden="true"></i>
            <input type="search" id="pd_recherche" class="form-control" placeholder="Rechercher un paramètre…" autocomplete="off">
        </div>

        @foreach($rubriques_pd as $groupe => $liens)
            @if(count($liens))
                <div class="col-12 pd-groupe" data-groupe="{{ $loop->index }}"><h2>{{ $groupe }}</h2></div>
                @foreach($liens as $lien)
                    <div class="col-12 pd-item" data-groupe="{{ $loop->parent->index }}">
                        <div class="card rubriques_accueil {{ !empty($lien['sensible']) ? 'pd-sensible' : '' }}" role="button" tabindex="0"
                             onclick="{{ isset($lien['formulaire']) ? "appelle_formulaire('".$lien['formulaire']."');" : "appelle_page('".$lien['page']."');" }}">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <span class="badge" aria-hidden="true"><i class="ti ti-{{ $lien['icone'] }}"></i></span>
                                    <div class="content-left">
                                        <h4><strong>{{ $lien['titre'] }}</strong></h4>
                                        <p class="subtitle">{{ $lien['detail'] }}</p>
                                    </div>
                                    <i class="ti ti-chevron-right pd-fleche" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        @endforeach

        <div class="col-12 pd-aucun" id="pd_aucun" role="status">Aucun paramètre ne correspond à la recherche.</div>

        <style>
            /* ---------- Paramètres divers : liste groupée claire (propre à cette page) ---------- */
            .param-divers { --pd-red: #d71920; --pd-ink: #20232a; --pd-muted: #6b7280; --pd-line: #e5e7eb; }
            .param-divers .param-master-detail { grid-template-columns: 330px minmax(0, 1fr); gap: 18px; margin: 0 !important; }

            .param-divers .param-master-list {
                position: sticky;
                top: 12px;
                height: auto !important;
                min-height: 0 !important;
                max-height: calc(100vh - 24px) !important;
                padding: 16px 14px 14px !important;
                border: 1px solid var(--pd-line) !important;
                border-radius: 16px !important;
                background: #f6f7f9 !important;
                box-shadow: 0 6px 20px rgba(25, 28, 34, .05) !important;
            }
            .param-divers .param-master-list::before { display: none !important; }
            .param-divers .param-master-list > * { margin-top: 0 !important; }
            .param-divers .param-master-list > .pd-item { padding: 4px 0 !important; }

            /* En-tête : titre et index sur fond blanc, paramètre ouvert sur l'aplat rouge */
            #affiche_les_pages:has(.pd-entete) { background: #e8edf4; }
            #affiche_les_pages > .container-xxl:has(.pd-entete) { max-width: 1320px; }
            .pd-entete {
                display: grid; grid-template-columns: minmax(0, 1fr) minmax(280px, 350px); margin-bottom: 22px; overflow: hidden;
                border-radius: 18px; background: #fff; box-shadow: 0 6px 20px rgba(25, 28, 34, .06); color: #20232a;
            }
            .pd-entete-titre { display: flex; flex-direction: column; min-width: 0; padding: 24px 28px 16px 32px; }
            .pd-ariane { display: flex; gap: 8px; margin: 0; padding: 0; list-style: none; color: #5f6672; font-size: .78rem; font-weight: 600; }
            .pd-ariane li + li::before { margin-right: 8px; color: #a7acb5; content: "/"; }
            .pd-ariane a { color: inherit; text-decoration: none; }
            .pd-ariane a:hover, .pd-ariane a:focus-visible { color: #d71920; text-decoration: underline; }
            .pd-entete h1 { margin: 6px 0 22px; color: #20232a; font-size: clamp(1.8rem, 3.4vw, 2.7rem); font-weight: 800; letter-spacing: -.035em; line-height: 1.05; }

            .pd-index { display: flex; flex-wrap: wrap; gap: 0 22px; margin-top: auto; }
            .pd-index-lien { min-height: 44px; padding: 0; border: 0; background: none; color: #4a505b; font-size: .86rem; font-weight: 650; white-space: nowrap; cursor: pointer; transition: color .15s ease; }
            .pd-index-lien span { margin-left: 1px; color: #6b7280; font-size: .7rem; font-weight: 700; vertical-align: .45em; font-variant-numeric: tabular-nums; }
            .pd-index-lien:hover { color: #d71920; }
            .pd-index-lien.est-choisi { color: #d71920; font-weight: 800; text-decoration: underline; text-decoration-thickness: 2px; text-underline-offset: 8px; }
            .pd-index-lien.est-choisi span { display: inline-block; color: #d71920; }
            .pd-index-lien:focus-visible { border-radius: 4px; outline: 2px solid #d71920; outline-offset: 3px; }

            .pd-ouvert { display: flex; flex-direction: column; justify-content: space-between; gap: 18px; padding: 24px 26px; background: #d71920; color: #fff; }
            .pd-ouvert > i { font-size: 2rem; line-height: 1; }
            .pd-ouvert small { display: block; color: #fff; font-size: .78rem; font-weight: 600; }
            .pd-ouvert strong { display: block; margin-top: 3px; color: #fff; font-size: 1.3rem; font-weight: 800; letter-spacing: -.015em; line-height: 1.2; overflow-wrap: anywhere; }
            .pd-ouvert p { margin: 4px 0 0; color: #fff; font-size: .82rem; }
            @media (max-width: 900px) {
                .pd-entete { grid-template-columns: minmax(0, 1fr); }
                .pd-entete-titre { padding: 20px 20px 12px; }
                .pd-entete h1 { margin-bottom: 12px; }
                .pd-ouvert { flex-direction: row; align-items: center; justify-content: flex-start; padding: 16px 20px; }
            }
            @media (prefers-reduced-motion: reduce) { .pd-index-lien { transition: none; } }

            /* Recherche */
            .param-divers .param-master-list > .pd-recherche { position: relative; padding: 0 0 8px !important; }
            .param-divers .pd-recherche i { position: absolute; top: 50%; left: 12px; color: #8a909b; font-size: 1rem; transform: translateY(calc(-50% - 2px)); pointer-events: none; }
            .param-divers .pd-recherche input { height: 42px; padding-left: 36px; border: 1px solid var(--pd-line); border-radius: 10px; background: #fff; font-size: .84rem; }
            .param-divers .pd-recherche input:focus { border-color: var(--pd-red); background: #fff; box-shadow: 0 0 0 3px rgba(215, 25, 32, .12); }

            /* Titres de groupe */
            .param-divers .param-master-list > .pd-groupe { padding: 22px 12px 8px !important; }
            .param-divers .pd-groupe h2 { display: flex; align-items: center; gap: 8px; margin: 0; color: #4a505b; font-size: .7rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
            .param-divers .pd-groupe h2::before { width: 14px; height: 3px; border-radius: 3px; background: var(--pd-red); content: ""; }
            .param-divers .pd-groupe h2::after { flex: 1; height: 1px; background: var(--pd-line); content: ""; }

            /* Lignes */
            .param-divers .param-master-list .rubriques_accueil {
                min-height: 0 !important;
                margin: 0;
                border: 1px solid var(--pd-line) !important;
                border-radius: 12px !important;
                background: #fff !important;
                box-shadow: 0 1px 2px rgba(25, 28, 34, .05) !important;
                transform: none !important;
                animation: none !important;
                cursor: pointer;
                transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease, background-color .15s ease;
            }
            .param-divers .param-master-list .rubriques_accueil::before,
            .param-divers .param-master-list .rubriques_accueil::after { display: none !important; }
            .param-divers .param-master-list .rubriques_accueil .card-body { min-height: 0 !important; padding: 12px 12px !important; }
            .param-divers .param-master-list .rubriques_accueil .d-flex { gap: 14px; }
            .param-divers .param-master-list .rubriques_accueil .content-left { flex: 1; min-width: 0; margin: 0 !important; }
            .param-divers .pd-fleche { order: 3; flex: 0 0 auto; color: #b6bac2; font-size: 1rem; transition: color .15s ease, transform .15s ease; }
            .param-divers .param-master-list .rubriques_accueil h4 strong { display: block; max-width: none !important; margin: 0 !important; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .param-divers .param-master-list .rubriques_accueil .badge {
                display: grid;
                width: 38px !important;
                height: 38px !important;
                flex: 0 0 38px;
                place-items: center;
                padding: 0 !important;
                border-radius: 10px !important;
                background: #f1f2f4 !important;
                color: var(--pd-ink) !important;
                transform: none !important;
                transition: background-color .15s ease, color .15s ease;
            }
            .param-divers .param-master-list .rubriques_accueil .badge i { font-size: 19px !important; }
            .param-divers .param-master-list .rubriques_accueil h4 { margin: 0 !important; color: var(--pd-ink) !important; font-size: .84rem !important; font-weight: 700; line-height: 1.3; }
            .param-divers .param-master-list .rubriques_accueil h4 strong { font-weight: 700; }
            .param-divers .param-master-list .rubriques_accueil .subtitle { margin: 1px 0 0 !important; overflow: hidden; color: var(--pd-muted) !important; font-size: .74rem !important; text-overflow: ellipsis; white-space: nowrap; }
            .param-divers .param-master-list .pd-sensible .badge { background: #fff2f2 !important; color: var(--pd-red) !important; }

            .param-divers .param-master-list .rubriques_accueil:hover { border-color: rgba(215, 25, 32, .35) !important; box-shadow: 0 6px 16px rgba(25, 28, 34, .08) !important; transform: translateY(-1px) !important; }
            .param-divers .param-master-list .rubriques_accueil:hover .badge { background: #fff2f2 !important; color: var(--pd-red) !important; }
            .param-divers .param-master-list .rubriques_accueil:hover .pd-fleche { color: var(--pd-red); transform: translateX(2px); }
            .param-divers .param-master-list .rubriques_accueil:focus-visible { outline: 2px solid var(--pd-red); outline-offset: 1px; }
            .param-divers .param-master-list .rubriques_accueil.is-param-active { border-color: var(--pd-red) !important; background: #fff5f5 !important; box-shadow: inset 4px 0 0 var(--pd-red), 0 6px 16px rgba(215, 25, 32, .12) !important; transform: none !important; }
            .param-divers .param-master-list .rubriques_accueil.is-param-active .pd-fleche { color: var(--pd-red); }
            .param-divers .param-master-list .rubriques_accueil.is-param-active .badge,
            .param-divers .param-master-list .rubriques_accueil.is-param-active:hover .badge { background: var(--pd-red) !important; color: #fff !important; }
            .param-divers .param-master-list .rubriques_accueil.is-param-active h4,
            .param-divers .param-master-list .rubriques_accueil.is-param-active h4 strong { color: var(--pd-red) !important; }

            .param-divers .param-master-list > .pd-aucun { display: none; padding: 18px 10px !important; color: var(--pd-muted); font-size: .8rem; text-align: center; }

            /* Panneau de droite : un seul message d'accueil, sans double bandeau */
            .param-divers .param-detail-pane { height: auto !important; min-height: 520px !important; overflow: hidden !important; border: 1px solid var(--pd-line) !important; border-radius: 16px !important; box-shadow: 0 6px 20px rgba(25, 28, 34, .05) !important; }
            .param-divers .param-detail-placeholder { min-height: 518px !important; background: #fff !important; }
            .param-divers .param-empty-banner { display: none !important; }
            .param-divers .param-empty-state { border: 0 !important; box-shadow: none !important; background: transparent !important; }

            @media (max-width: 1100px) { .param-divers .param-master-detail { grid-template-columns: 260px minmax(0, 1fr); } }
            @media (max-width: 760px) {
                .param-divers .param-master-list { position: static; max-height: none !important; margin-bottom: 12px; }
                .param-divers .param-detail-pane, .param-divers .param-detail-placeholder { min-height: 360px !important; }
            }
        </style>
        <script>
            // Propre à cette page : recherche sans accents, clavier et état actif de la liste.
            $(function () {
                var $liste = $('.param-divers');

                // Le script de la vue maître/détail marque la 1re ligne active sans l'ouvrir : on retire ce faux état.
                $liste.find('.rubriques_accueil').removeClass('is-param-active').removeAttr('aria-current');

                function pd_normalise(texte) {
                    return (texte || '').toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                }

                var pd_rubrique = '';

                function pd_filtre() {
                    var terme = pd_normalise($.trim($('#pd_recherche').val()));
                    var visibles = 0;
                    $liste.find('.pd-item').each(function () {
                        var ok = (pd_rubrique === '' || String($(this).data('groupe')) === pd_rubrique)
                            && (!terme || pd_normalise($(this).text()).indexOf(terme) !== -1);
                        $(this).toggle(ok);
                        if (ok) { visibles++; }
                    });
                    $liste.find('.pd-groupe').each(function () {
                        var groupe = $(this).data('groupe');
                        var restants = $liste.find('.pd-item[data-groupe="' + groupe + '"]').filter(function () { return this.style.display !== 'none'; }).length;
                        $(this).toggle(restants > 0);
                    });
                    $('#pd_aucun').toggle(visibles === 0);
                }

                // Index de l'en-tête : limite la liste à une rubrique
                function pd_choisir_rubrique(rubrique) {
                    pd_rubrique = rubrique;
                    $liste.find('.pd-index-lien').each(function () {
                        var choisi = $(this).attr('data-rubrique') === rubrique;
                        $(this).toggleClass('est-choisi', choisi).attr('aria-pressed', choisi ? 'true' : 'false');
                    });
                    pd_filtre();
                }

                $liste.on('click', '.pd-index-lien', function () {
                    $('#pd_recherche').val('');
                    pd_choisir_rubrique($(this).attr('data-rubrique'));
                });

                // La recherche porte toujours sur toutes les rubriques
                $('#pd_recherche').on('input', function () { pd_choisir_rubrique(''); }).on('keydown', function (e) {
                    if (e.key === 'Escape') { $(this).val(''); pd_choisir_rubrique(''); }
                });

                $liste.on('keydown', '.rubriques_accueil', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); $(this).trigger('click'); }
                });

                $liste.on('click', '.rubriques_accueil', function () {
                    $liste.find('.rubriques_accueil').removeAttr('aria-current');
                    $(this).attr('aria-current', 'page');

                    // L'en-tête rappelle le paramètre ouvert
                    var $ouvert = $('#pd_ouvert');
                    var groupe = $(this).closest('.pd-item').data('groupe');
                    $ouvert.find('> i').attr('class', $(this).find('.badge i').attr('class'));
                    $ouvert.find('small').text($liste.find('.pd-groupe[data-groupe="' + groupe + '"] h2').text());
                    $ouvert.find('strong').text($(this).find('h4').text().trim());
                    $ouvert.find('p').text($(this).find('.subtitle').text().trim());
                });
            });
        </script>

        {{-- Ancienne grille de tuiles : remplacée par la liste groupée ci-dessus, conservée pour mémoire (non affichée). --}}
        @if(false)
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('ajouter_produit_pharmaceutique');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Médicaments</strong></h4><p class="subtitle">Ajouter / Lier les pathologies</p>
                        </div>
                        <span class="badge bg-label-primary rounded-circle p-2">
                            <i class="ti ti-pill ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('autoriser_medicament_page');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Autoriser</strong></h4><p class="subtitle">Médicament non remboursé</p>
                        </div>
                        <span class="badge bg-label-success rounded-circle p-2">
                            <i class="ti ti-circle-check ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
		{{-- <div class="col-sm-6 col-xl-3">
			<div onclick="appelle_page('plafonds_pharmacies_page');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
				<div class="card-body">
					<div class="d-flex align-items-center justify-content-between">
						<div class="content-left">
							<h4><strong>Plafonds pharmacies</strong></h4><p class="subtitle">Définir / consulter</p>
						</div>
						<span class="badge bg-label-warning rounded-circle p-2">
							<i class="ti ti-building-store ti-md"></i>
						</span>
					</div>
				</div>
			</div>
		</div> --}}
		{{-- <div class="col-sm-6 col-xl-3">
            <div onclick="affiche_plafonds_atteints();" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Plafonds atteints</strong></h4><p class="subtitle">Pharmacies</p>
                        </div>
                        <span class="badge bg-label-danger rounded-circle p-2">
                            <i class="ti ti-alert-triangle ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="ouvrir_conso_chc();" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Points C.H.C</strong></h4><p class="subtitle">Consommation mensuelle C.H.C</p>
                        </div>
                        <span class="badge bg-label-danger rounded-circle p-2">
                            <i class="ti ti-wallet ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('prix_produits_pharmaceutiques');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Prix</strong></h4><p class="subtitle">Médicaments</p>
                        </div>
                        <span class="badge bg-label-twitter rounded-circle p-2">
                            <i class="ti ti-currency-dollar ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('supprimer_bon');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Suppression</strong></h4><p class="subtitle">Bons & prises en charge</p>
                        </div>
                        <span class="badge bg-label-youtube rounded-circle p-2">
                            <i class="ti ti-trash-x ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('restauration_bon');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Restauration</strong></h4><p class="subtitle">Bons annules</p>
                        </div>
                        <span class="badge bg-label-success rounded-circle p-2">
                            <i class="ti ti-refresh ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('annulation_facture_optique');" style="cursor: pointer; border-bottom: 3px solid #f59e42; border-top: 3px solid #f59e42; border-left: 1px solid #f59e42; border-right: 1px solid #f59e42; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Annulation</strong></h4><p class="subtitle">Facture optique</p>
                        </div>
                        <span class="badge bg-label-warning rounded-circle p-2">
                            <i class="ti ti-eye-off ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('calculer_majoration');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Calculer</strong></h4><p class="subtitle">La majoration</p>
                        </div>
                        <span class="badge bg-label-primary rounded-circle p-2">
                            <i class="ti ti-calculator ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('visualisation');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Renvoyer</strong></h4><p class="subtitle">Code de validation</p>
                        </div>
                        <span class="badge bg-label-vimeo rounded-circle p-2">
                            <i class="ti ti-message-code ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('verification_optique');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Vérification</strong></h4><p class="subtitle">Optique</p>
                        </div>
                        <span class="badge bg-label-slack rounded-circle p-2">
                            <i class="ti ti-eye ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        @if(session()->get('userdata')['user_profil'] == '7')
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('creer_utilisateurs');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Utilisateurs</strong></h4><p class="subtitle">Créer & gérer</p>
                        </div>
                        <span class="badge bg-label-dark rounded-circle p-2">
                            <i class="ti ti-user-cog ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('sessions_utilisateurs');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Sessions</strong></h4><p class="subtitle">Des utilisateurs</p>
                        </div>
                        <span class="badge bg-label-warning rounded-circle p-2">
                            <i class="ti ti-device-desktop-analytics ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        @endif
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('reinitiliser_mdp');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Mot de passe</strong></h4><p class="subtitle">Réinitialiser</p>
                        </div>
                        <span class="badge bg-label-instagram rounded-circle p-2">
                            <i class="ti ti-key ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('autoriser_des_bons');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Autorisations</strong></h4><p class="subtitle">Des bons</p>
                        </div>
                        <span class="badge bg-label-success rounded-circle p-2">
                            <i class="ti ti-circle-check ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('autoriser_plafond_pharmacie');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Autoriser</strong></h4><p class="subtitle"> </p><strong>+30.000 F</strong> en pharmacie
                        </div>
                        <span class="badge bg-label-reddit rounded-circle p-2">
                            <i class="ti ti-pills ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('creer_prestataire');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Prestataire</strong></h4><p class="subtitle">Créer</p>
                        </div>
                        <span class="badge bg-label-linkedin rounded-circle p-2">
                            <i class="ti ti-building-store ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('ajouter_medecin');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Médécin</strong></h4><p class="subtitle">Ajouter</p>
                        </div>
                        <span class="badge bg-label-info rounded-circle p-2">
                            <i class="ti ti-user-heart ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        <!-- Bouton Pharmacie de garde -->
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('pharmacies_garde_form');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Pharmacie de garde</strong></h4><p class="subtitle">Importer / Consulter</p>
                        </div>
                        <span class="badge bg-label-primary rounded-circle p-2">
                            <i class="ti ti-building-store ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('ajouter_medecin_clinique');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Examen</strong></h4><p class="subtitle">Créer</p>
                        </div>
                        <span class="badge bg-label-info rounded-circle p-2">
                            <i class="ti ti-test-pipe ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>--}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('prime_adherents');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Pri</strong></h4><p class="subtitle">Créer</p>
                        </div>
                        <span class="badge bg-label-success rounded-circle p-2">
                            <i class="ti ti-shield-check ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        <!-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('liste_medecins');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Médecins</strong></h4><p class="subtitle">Liste & gestion</p>
                        </div>
                        <span class="badge bg-label-info rounded-circle p-2">
                            <i class="ti ti-user-heart ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> -->
        @if(session()->get('userdata')['user_profil'] == '7')
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('annule_facturation_mensuelle');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Facturation</strong></h4><p class="subtitle">Annuler une facturation</p>
                        </div>
                        <span class="badge bg-label-instagram rounded-circle p-2">
                            <i class="ti ti-x ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        @endif
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('enregistrer_tarif_prestataire');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Tarifs</strong></h4><p class="subtitle">Prestataires / Clients</p>
                        </div>
                        <span class="badge bg-label-success rounded-circle p-2">
                            <i class="ti ti-barcode ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('edition_de_convetion');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Convention</strong></h4><p class="subtitle">Faire une édition</p>
                        </div>
                        <span class="badge bg-label-linkedin rounded-circle p-2">
                            <i class="ti ti-file-invoice ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('reseau_dedie');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Réseau soins</strong></h4><p class="subtitle">Dédié / Non dédié</p>
                        </div>
                        <span class="badge bg-label-success rounded-circle p-2">
                            <i class="ti ti-share-3 ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        {{-- @if((session()->get('userdata')['user_profil'] == '7') || (session()->get('userdata')['user_profil'] == '3') || (session()->get('userdata')['user_profil'] == '1'))
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('liaison_medicament_pathologie');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Liaison</strong></h4><p class="subtitle">Médicaments - Pathologies</p>
                        </div>
                        <span class="badge bg-label-warning rounded-circle p-2">
                            <i class="ti ti-link ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        @endif --}}
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('edition_reseau_soins')" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4 class="mb-0"><strong>Imprimer</strong></h4>
                            Le réseau de soins
                        </div>
                        <span class="badge bg-label-primary rounded-circle p-2">
                            <img src="{{config('app.url')}}public/thm/img/image_pdf.jpg">
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_formulaire('creation_agence_optique');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4 class="mb-0"><strong>Création</strong></h4>
                            Agence optique
                        </div>
                        <span class="badge bg-label-primary rounded-circle p-2">
                            <i class="ti ti-building-store ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        @if(session()->get('userdata')['user_profil'] < '8')
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_formulaire('annuler_duplicata');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4 class="mb-0"><strong>Duplicata</strong></h4>
                            Annulation d'un duplicata
                        </div>
                        <span class="badge bg-label-danger rounded-circle p-2">
                            <i class="ti ti-x ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('ajouter_medecin_clinique');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Examen</strong></h4><p class="subtitle">Créer</p>
                        </div>
                        <span class="badge bg-label-info rounded-circle p-2">
                            <i class="ti ti-test-pipe ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('ajouter_medecin_duplique');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Garantie</strong></h4><p class="subtitle">Créer</p>
                        </div>
                        <span class="badge bg-label-success rounded-circle p-2">
                            <i class="ti ti-shield-check ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('prime_adherents');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Adhérents/Apporteur</strong></h4><p class="subtitle">Voir la liste</p>
                        </div>
                        <span class="badge bg-label-success rounded-circle p-2">
                            <i class="ti ti-file-invoice ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}

        <!--<div class="col-sm-6 col-xl-3">-->
        <!--    <div onclick="appelle_page('distributeur_sms_page');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">-->
        <!--        <div class="card-body">-->
        <!--            <div class="d-flex align-items-center justify-content-between">-->
        <!--                <div class="content-left">-->
        <!--                    <h4><strong>Distributeur SMS</strong></h4><p class="subtitle">Global</p>-->
        <!--                </div>-->
        <!--                <span class="badge bg-label-success rounded-circle p-2">-->
        <!--                    <i class="ti ti-message ti-md"></i>-->
        <!--                </span>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->

        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="window.location.href='/sogemadsante/admin/services-sms'" style="cursor: pointer; border-bottom: 3px solid #667eea; border-top: 3px solid #667eea; border-left: 1px solid #667eea; border-right: 1px solid #667eea; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Services SMS</strong></h4><p class="subtitle">Par service</p>
                        </div>
                        <span class="badge bg-label-primary rounded-circle p-2">
                            <i class="ti ti-message-circle ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        <!-- Nouveaux paramètres prioritaires -->
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('configuration_taux_remboursement');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Taux remboursement</strong></h4><p class="subtitle">Configurer les %</p>
                        </div>
                        <span class="badge bg-label-primary rounded-circle p-2">
                            <i class="ti ti-percentage ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>--}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('adherents_police_page');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Adhérents</strong></h4><p class="subtitle">Par police</p>
                        </div>
                        <span class="badge bg-label-warning rounded-circle p-2">
                            <i class="ti ti-users ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('adherents_commerciaux_page');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Nombre d'adhérents</strong></h4><p class="subtitle">Par commerciaux</p>
                        </div>
                        <span class="badge bg-label-info rounded-circle p-2">
                            <i class="ti ti-users ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="window.location.href = '/sogemadsante/rapportPDF';" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Rapport annuel</strong></h4><p class="subtitle">Rapport annuel des clients </p>
                        </div>
                        <span class="badge bg-label-dark rounded-circle p-2">
                            <i class="ti ti-file ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}

        {{-- <div class="col-sm-6 col-xl-3">
            <div onclick="appelle_page('modification_prise_en_charge');" style="cursor: pointer; border-bottom: 3px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); background: white;" class="card rubriques_accueil">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="content-left">
                            <h4><strong>Modification</strong></h4><p class="subtitle">Prise en charge</p>
                        </div>
                        <span class="badge bg-label-info rounded-circle p-2">
                            <i class="ti ti-edit ti-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div> --}}
        @endif
        @endif
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_form_parametre_archivage" value="{{('form_parametre_archivage')}}">

<script>
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#boutons_2').hide();
</script>

<script>
function appelle_page_debug(page){
    try{ console.log('[debug] appelle_page_debug clicked ->', page); }catch(e){}
    try{ console.log('[debug] user_firstime =', $('#user_firstime').val()); }catch(e){}
    // Envoi d'un ping direct au backend pour tracer le paramètre envoyé
    try{
        var url = $('#action_appelle_page').val() || 'appelle_page';
        var token = $('meta[name="csrf-token"]').attr('content') || '';
        $.post(url, { page: page, id: '', background: '', _token: token }, function(resp){
            try{ console.log('[debug] backend ping response for', page, resp); }catch(e){}
        }).fail(function(xhr){
            try{ console.error('[debug] backend ping failed', xhr.status, xhr.responseText); }catch(e){}
        });
    }catch(e){ console.error('debug ping failed', e); }

    // Appel normal pour afficher la page (peut être interrompu par user_firstime)
    try{ appelle_page(page); }catch(e){ console.error('appelle_page call failed', e); }
}
</script>





<script>
    // Styles CSS pour corriger l'affichage de Select2 dans les modals
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .modal .select2-container--open { z-index: 9999 !important; }
            .modal .select2-dropdown { z-index: 9999 !important; }
            .modal .select2-results { z-index: 9999 !important; }
            .modal .select2-search { z-index: 9999 !important; }
        `)
        .appendTo('head');



    // Examen: génération et enregistrement
    function genererCodeExamenAutoParam() {
        const libelle = ($('#denomination_examen').val()||'').trim();
        const famille = $('#codfamexam').val();
        if (!libelle || !famille) return;
        const prefix = famille.toUpperCase();
        let suffix = '';
        const lib = libelle.toLowerCase();
        const mapMots = { b:['hemogramme','glycemie','uree','bilan','sang','urine'], y:['echo','echographie','irm','scanner','tdm','radio'], z:['echo','echographie','irm','scanner','tdm','radio'] };
        const liste = mapMots[prefix.toLowerCase()] || [];
        for (const mot of liste) { if (lib.includes(mot)) { suffix = mot.substring(0, 2).toUpperCase(); break; } }
        if (!suffix) {
            const mots = libelle.split(' ').filter(m=>m.length>0);
            suffix = (mots.length===1? mots[0].substring(0, 2) : mots.map(m=>m[0]).join('').substring(0,2)).toUpperCase();
        }
        $('#numexam').val(prefix + suffix);
        if (prefix === 'B') $('#codgaran_examen').val('B'); else $('#codgaran_examen').val('Z');
    }
    $(document).on('input', '#denomination_examen', function(){ if (!$('#numexam').val()) setTimeout(genererCodeExamenAutoParam, 400); });
    $(document).on('change', '#codfamexam', function(){ if (!$('#numexam').val()) genererCodeExamenAutoParam(); });
    $(document).on('click', '#btnGenererCodeExamen', genererCodeExamenAutoParam);


</script>

{{-- existing content above --}}
<style>
    /* Modal pro centré et moderne */
    #modalAutoriserMedicament .modal-dialog {
        display: flex;
        align-items: center;
        min-height: calc(100vh - 1rem);
        justify-content: center;
    }
    #modalAutoriserMedicament .modal-content {
        border-radius: 18px;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.18);
        border: none;
        background: #f8fafc;
        padding-bottom: 0.5em;
        animation: modalFadeIn 0.4s cubic-bezier(.4,2,.6,1) 1;
    }
    @keyframes modalFadeIn {
        from { transform: translateY(40px) scale(0.98); opacity: 0; }
        to { transform: none; opacity: 1; }
    }
    #modalAutoriserMedicament .modal-header {
        background: linear-gradient(135deg, #58b8e5 0%, #2f1c9c 100%);
        color: #fff;
        border-top-left-radius: 18px;
        border-top-right-radius: 18px;
        border-bottom: none;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.08);
        padding-top: 1.1em;
        padding-bottom: 1.1em;
    }
    #modalAutoriserMedicament .modal-title {
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: 0.01em;
        display: flex;
        align-items: center;
        gap: 0.5em;
    }
    #modalAutoriserMedicament .btn-close {
        filter: invert(1);
        opacity: 0.8;
        transition: opacity 0.2s;
    }
    #modalAutoriserMedicament .btn-close:hover {
        opacity: 1;
    }
    #modalAutoriserMedicament .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.3em;
    }
    #modalAutoriserMedicament input.form-control, #modalAutoriserMedicament select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        font-size: 1em;
        box-shadow: none;
        transition: border-color 0.2s;
    }
    #modalAutoriserMedicament input.form-control:focus, #modalAutoriserMedicament select.form-select:focus {
        border-color: #58b8e5;
        box-shadow: 0 0 0 2px #58b8e533;
    }
    #modalAutoriserMedicament .btn-primary {
        background: linear-gradient(90deg, #58b8e5 0%, #2f1c9c 100%);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.08);
        transition: background 0.2s, box-shadow 0.2s;
    }
    #modalAutoriserMedicament .btn-primary:hover {
        background: linear-gradient(90deg, #2f1c9c 0%, #58b8e5 100%);
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    #modalAutoriserMedicament .btn-secondary {
        border-radius: 8px;
        font-weight: 500;
    }
    #modalAutoriserMedicament .modal-footer {
        border-bottom-left-radius: 18px;
        border-bottom-right-radius: 18px;
        border-top: none;
        background: #f8fafc;
        padding-top: 0.8em;
        padding-bottom: 1.1em;
    }
    #modalAutoriserMedicament .table {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 0;
        box-shadow: 0 1px 4px 0 rgba(44, 62, 80, 0.06);
    }
    #modalAutoriserMedicament .table th {
        background: #e0f2fe;
        color: #2563eb;
        font-weight: 700;
        border: none;
        font-size: 0.98em;
    }
    #modalAutoriserMedicament .table td {
        border: none;
        font-size: 0.97em;
        color: #334155;
        vertical-align: middle;
    }
    #modalAutoriserMedicament .table-striped > tbody > tr:nth-of-type(odd) {
        background: #f1f5f9;
    }
    #modalAutoriserMedicament .table-striped > tbody > tr:nth-of-type(even) {
        background: #fff;
    }
    #modalAutoriserMedicament .table-responsive {
        border-radius: 10px;
        margin-top: 0.5em;
    }
    #modalAutoriserMedicament .text-end.mt-3 {
        margin-top: 1.2em !important;
    }
    #modalAutoriserMedicament .form-control:disabled, #modalAutoriserMedicament .form-select:disabled {
        background: #f1f5f9;
        color: #94a3b8;
    }
    @media (max-width: 600px) {
        #modalAutoriserMedicament .modal-dialog {
            min-width: 98vw;
            margin: 0;
        }
        #modalAutoriserMedicament .modal-content {
            padding: 0.2em;
        }
        #modalAutoriserMedicament .modal-header, #modalAutoriserMedicament .modal-footer {
            padding-left: 0.7em;
            padding-right: 0.7em;
        }
    }
</style>
<div class="modal fade" id="modalAutoriserMedicament" tabindex="-1" aria-labelledby="modalAutoriserMedicamentLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAutoriserMedicamentLabel" style="color:#fff;">
                    <i class="menu-icon tf-icons ti ti-circle-check"></i> Autoriser médicament non remboursé
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Matricule</label>
                        <input type="text" id="ex_matricule" class="form-control" placeholder="SXXXXXXXXXXXXX" />
                    </div>
                    <div class="col-md-7">
                        <label class="form-label">Médicament (code)</label>
                        <select id="ex_pr_code" class="form-select select2">
                            <option value="">-- Sélectionner --</option>
                            @foreach(($medicaments ?? []) as $med)
                            <option value="{{$med->pr_code}}">{{$med->pr_code}} - {{$med->pr_nom}}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Saisissez le code <b>pr_code</b>.</small>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button class="btn btn-primary px-4 py-2" onclick="ajouter_exception_modal()">
                        <i class="ti ti-plus"></i> Ajouter
                    </button>
                </div>
                <hr>
                <div class="mb-2">
                    <input type="text" id="ex_search" class="form-control" placeholder="Filtrer (matricule / code / nom)" oninput="charger_exceptions_modal()" />
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Matricule</th>
                                <th>Code</th>
                                <th>Médicament</th>
                                <th>Date</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="exceptions_tbody_modal"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Adhérents par Commerciaux -->
<div class="modal fade" id="modalAdherentsCommerciaux" tabindex="-1" aria-labelledby="modalAdherentsCommerciauxLabel" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-xl" style="height: 85vh; max-height: 85vh;">
        <div class="modal-content" style="display: flex; flex-direction: column; height: 100%; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
            <!-- Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; flex-shrink: 0; padding: 1.5rem; border-bottom: none;">
                <h5 class="modal-title fw-bold d-flex align-items-center" id="modalAdherentsCommerciauxLabel" style="font-size: 1.25rem;">
                    <span class="d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; background: rgba(255,255,255,0.2); border-radius: 12px; backdrop-filter: blur(10px);">
                        <i class="ti ti-users" style="font-size: 24px;"></i>
                    </span>
                    <span>Adhérents par Commerciaux</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.9;"></button>
            </div>

            <!-- Body -->
            <div class="modal-body" style="flex: 1; overflow-y: auto; overflow-x: hidden; min-height: 0; background: #f8f9fa; padding: 1.5rem;">

                <!-- Filtres Section -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <div class="card-body p-4">
                        <h6 class="card-title mb-4 d-flex align-items-center" style="color: #667eea; font-weight: 600;">
                            <i class="ti ti-filter me-2"></i> Filtres de recherche
                        </h6>

                        <!-- Sélection des clients -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold" style="color: #495057;">
                                <i class="ti ti-building-store me-1"></i> Client(s)
                                <span class="text-danger">*</span>
                            </label>
                            <div class="d-flex gap-2 mb-3">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectionnerTousLesClients()" style="border-radius: 8px; transition: all 0.3s;">
                                    <i class="ti ti-check-all me-1"></i> Tout sélectionner
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectionnerTousLesClients()" style="border-radius: 8px; transition: all 0.3s;">
                                    <i class="ti ti-x me-1"></i> Tout désélectionner
                                </button>
                            </div>
                            <select id="numcli_commerciaux_modal" class="form-select select2" multiple style="width: 100%; border-radius: 8px; border: 2px solid #e9ecef;">
                            </select>
                            <small class="text-muted mt-2 d-block">
                                <i class="ti ti-info-circle me-1"></i> Sélectionnez un ou plusieurs clients publiés
                            </small>
                        </div>

                        <!-- Période -->
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold" style="color: #495057;">
                                    <i class="ti ti-calendar me-1"></i> Date début
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="date" id="date_debut_commerciaux" class="form-control" style="border-radius: 8px; border: 2px solid #e9ecef; padding: 0.625rem;" />
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold" style="color: #495057;">
                                    <i class="ti ti-calendar me-1"></i> Date fin
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="date" id="date_fin_commerciaux" class="form-control" style="border-radius: 8px; border: 2px solid #e9ecef; padding: 0.625rem;" />
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-success w-100" onclick="chargerAdherentsCommerciaux()" style="border-radius: 8px; padding: 0.625rem; font-weight: 600; box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3); transition: all 0.3s;">
                                    <i class="ti ti-search me-1"></i> Rechercher
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Résultats Section -->
                <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body p-4">
                        <h6 class="card-title mb-3 d-flex align-items-center" style="color: #667eea; font-weight: 600;">
                            <i class="ti ti-table me-2"></i> Résultats
                        </h6>
                        <div class="table-responsive" style="border-radius: 8px; overflow: hidden;">
                            <table class="table table-hover table-sm mb-0" id="tableau_adherents_commerciaux" style="font-size: 12px;">
                                <thead style="background: #667eea; color: white;" id="thead_adherents_commerciaux">
                                    <tr>
                                        <th style="border: none; padding: 12px; font-weight: 600; color:#fff;">Commercial</th>
                                        <th style="border: none; padding: 12px; font-weight: 600; color:#fff;">Code</th>
                                        <th colspan="12" style="text-align: center; border: none; padding: 12px; font-weight: 600; color:#fff;">Mois</th>
                                        <th style="border: none; padding: 12px; font-weight: 600; color:#fff;">Total</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_adherents_commerciaux" style="background: white;">
                                    <tr>
                                        <td colspan="15" class="text-center text-muted" style="padding: 3rem;">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ti ti-search" style="font-size: 48px; opacity: 0.3; margin-bottom: 1rem;"></i>
                                                <span style="font-size: 14px;">Sélectionnez un client et une période pour afficher les résultats</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <div class="modal-footer" style="flex-shrink: 0; border-top: 2px solid #e9ecef; background: white; padding: 1.25rem 1.5rem; gap: 10px;">
                <button type="button" class="btn btn-success d-flex align-items-center" onclick="exporter_excel_adherents_commerciaux()" style="border-radius: 8px; padding: 0.625rem 1.25rem; font-weight: 600; box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3); transition: all 0.3s;">
                    <i class="ti ti-file-spreadsheet me-2"></i> Exporter Excel
                </button>
                <button type="button" class="btn btn-primary d-flex align-items-center" onclick="imprimer_adherents_commerciaux()" style="border-radius: 8px; padding: 0.625rem 1.25rem; font-weight: 600; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3); transition: all 0.3s;">
                    <i class="ti ti-printer me-2"></i> Imprimer
                </button>
                <button type="button" class="btn btn-secondary d-flex align-items-center" data-bs-dismiss="modal" style="border-radius: 8px; padding: 0.625rem 1.25rem; font-weight: 600;">
                    <i class="ti ti-x me-2"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animations pour les boutons de la modal adhérents commerciaux */
    #modalAdherentsCommerciaux .btn {
        transition: all 0.3s ease;
    }

    #modalAdherentsCommerciaux .btn:hover {
        transform: translateY(-2px);
    }

    #modalAdherentsCommerciaux .btn-success:hover {
        box-shadow: 0 6px 16px rgba(40, 167, 69, 0.4);
    }

    #modalAdherentsCommerciaux .btn-primary:hover {
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.4);
    }

    #modalAdherentsCommerciaux .btn-outline-primary:hover,
    #modalAdherentsCommerciaux .btn-outline-secondary:hover {
        transform: scale(1.05);
    }

    /* Style pour le tableau */
    #tableau_adherents_commerciaux tbody tr {
        transition: all 0.2s ease;
    }

    #tableau_adherents_commerciaux tbody tr:hover {
        background-color: #f8f9fa !important;
        transform: scale(1.01);
    }

    /* Cartes avec effet hover */
    #modalAdherentsCommerciaux .card {
        transition: all 0.3s ease;
    }

    #modalAdherentsCommerciaux .card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }

    /* Inputs focus */
    #modalAdherentsCommerciaux .form-control:focus,
    #modalAdherentsCommerciaux .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
    }

    /* Animation pour le modal */
    #modalAdherentsCommerciaux .modal-content {
        animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
function open_modal_autoriser_medicament(){
    $('#modalAutoriserMedicament').modal('show');
    setTimeout(function(){
        try{
            if ($.fn.select2) {
                var hasPreloadedOptions = ($('#ex_pr_code option').length > 1);
                if (hasPreloadedOptions) {
                    $('#ex_pr_code').select2({
                        width: '100%',
                        dropdownParent: $('#modalAutoriserMedicament'),
                        placeholder: 'Sélectionner un médicament'
                    });
                } else {
                    $('#ex_pr_code').select2({
                        width: '100%',
                        dropdownParent: $('#modalAutoriserMedicament'),
                        placeholder: 'Rechercher un médicament…',
                        ajax: {
                            url: $('#action_recherche_liste_medicaments').val() || 'recherche_liste_medicaments',
                            type: 'POST',
                            delay: 250,
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            data: function (params) { return { q: params.term||'' }; },
                            processResults: function (data) {
                                let list = [];
                                try { list = (typeof data === 'string') ? JSON.parse(data) : data; } catch(e) { list = []; }
                                return { results: (list||[]).map(it => ({ id: it.pr_code, text: it.pr_code+' - '+it.pr_nom })) };
                            }
                        },
                        minimumInputLength: 0
                    });
                }
            }
        }catch(e){}
        charger_exceptions_modal();
    }, 200);
}
function charger_exceptions_modal(){
    const term = $('#ex_search').val()||'';
    $.post('exceptions_rembourse_list', { term: term, _token: '{{csrf_token()}}' }, function(resp){
        if(!resp.success){ return; }
        const rows = (resp.exceptions||[]).map(ex => `
            <tr>
                <td>${ex.matricule}</td>
                <td>${ex.pr_code}</td>
                <td>${ex.pr_nom||''}</td>
                <td>${(ex.created_at||'').replace('T',' ').substring(0,16)}</td>
                <td class="text-end"><button class="btn btn-sm btn-danger" onclick="supprimer_exception_modal(${ex.id})">Supprimer</button></td>
            </tr>`).join('');
        $('#exceptions_tbody_modal').html(rows);
    });
}
function ajouter_exception_modal(){
    const matricule = ($('#ex_matricule').val()||'').trim();
    const pr_code = ($('#ex_pr_code').val()||'').trim();
    if(!matricule || !pr_code){ Swal.fire({icon:'error', title:'Renseignez matricule et médicament'}); return; }
    $.post('exceptions_rembourse_add', { matricule, pr_code, _token: '{{csrf_token()}}' }, function(resp){
        if(resp.success){
            $('#ex_matricule').val('');
            $('#ex_pr_code').val(null).trigger('change');
            charger_exceptions_modal();
            Swal.fire({icon:'success', title:'Ajout effectué', timer: 1500, showConfirmButton: false});
            $('#modalAutoriserMedicament').modal('hide');
        }else{
            Swal.fire({icon:'error', title: resp.message||'Erreur'});
        }
    });
}
function supprimer_exception_modal(id){
    if(!confirm('Supprimer cette exception ?')) return;
    $.post('exceptions_rembourse_delete', { id, _token: '{{csrf_token()}}' }, function(resp){
        if(resp.success){ charger_exceptions_modal(); }
    });
}
</script>

<!-- Modal Plafonds Pharmacies -->
<style>
    /* Modal pro centré et moderne pour plafonds pharmacies */
    #modalPlafondsPharmacies .modal-dialog {
        display: flex;
        align-items: center;
        min-height: calc(100vh - 1rem);
        justify-content: center;
    }
    #modalPlafondsPharmacies .modal-content {
        border-radius: 18px;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.18);
        border: none;
        background: #f8fafc;
        padding-bottom: 0.5em;
        animation: modalFadeIn 0.4s cubic-bezier(.4,2,.6,1) 1;
    }
    #modalPlafondsPharmacies .modal-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #fff;
        border-top-left-radius: 18px;
        border-top-right-radius: 18px;
        border-bottom: none;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.08);
        padding-top: 1.1em;
        padding-bottom: 1.1em;
    }
    #modalPlafondsPharmacies .modal-title {
        font-size: 1.18rem;
        font-weight: 700;
        letter-spacing: 0.01em;
        display: flex;
        align-items: center;
        gap: 0.5em;
    }
    #modalPlafondsPharmacies .btn-close {
        filter: invert(1);
        opacity: 0.8;
        transition: opacity 0.2s;
    }
    #modalPlafondsPharmacies .btn-close:hover {
        opacity: 1;
    }
    #modalPlafondsPharmacies .btn-warning {
        background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        color: #fff;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.08);
        transition: background 0.2s, box-shadow 0.2s;
    }
    #modalPlafondsPharmacies .btn-warning:hover {
        background: linear-gradient(90deg, #d97706 0%, #f59e0b 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    #modalPlafondsPharmacies .btn-secondary {
        border-radius: 8px;
        font-weight: 500;
    }
    #modalPlafondsPharmacies .modal-footer {
        border-bottom-left-radius: 18px;
        border-bottom-right-radius: 18px;
        border-top: none;
        background: #f8fafc;
        padding-top: 0.8em;
        padding-bottom: 1.1em;
    }
    #modalPlafondsPharmacies .table {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 0;
        box-shadow: 0 1px 4px 0 rgba(44, 62, 80, 0.06);
    }
    #modalPlafondsPharmacies .table th {
        background: #fef3c7;
        color: #b45309;
        font-weight: 700;
        border: none;
        font-size: 0.98em;
    }
    #modalPlafondsPharmacies .table td {
        border: none;
        font-size: 0.97em;
        color: #334155;
        vertical-align: middle;
    }
    #modalPlafondsPharmacies .table-striped > tbody > tr:nth-of-type(odd) {
        background: #f1f5f9;
    }
    #modalPlafondsPharmacies .table-striped > tbody > tr:nth-of-type(even) {
        background: #fff;
    }
    #modalPlafondsPharmacies .table-responsive {
        border-radius: 10px;
        margin-top: 0.5em;
    }
    @media (max-width: 600px) {
        #modalPlafondsPharmacies .modal-dialog {
            min-width: 98vw;
            margin: 0;
        }
        #modalPlafondsPharmacies .modal-content {
            padding: 0.2em;
        }
        #modalPlafondsPharmacies .modal-header, #modalPlafondsPharmacies .modal-footer {
            padding-left: 0.7em;
            padding-right: 0.7em;
        }
    }
</style>
<div class="modal fade" id="modalPlafondsPharmacies" tabindex="-1" aria-labelledby="modalPlafondsPharmaciesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPlafondsPharmaciesLabel" style="color:#fff;">
                    <i class="ti ti-building"></i> Gestion des plafonds pharmacies
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button class="btn btn-warning px-4 py-2" onclick="ouvrir_formulaire_plafond()">
                        <i class="ti ti-pill"></i> Ajouter un plafond
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-sm mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Code Pharmacie</th>
                                <th>Plafond (F CFA)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="plafonds_pharmacies_tbody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Adhérents par police -->
<div class="modal fade" id="modalAdherentsPolice" tabindex="-1" aria-labelledby="modalAdherentsPoliceLabel" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-xl" style="height: 85vh; max-height: 85vh;">
        <div class="modal-content" style="display: flex; flex-direction: column; height: 100%; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
            <!-- Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; flex-shrink: 0; padding: 1.5rem; border-bottom: none;">
                <h5 class="modal-title fw-bold d-flex align-items-center" id="modalAdherentsPoliceLabel" style="font-size: 1.25rem;">
                    <span class="d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; background: rgba(255,255,255,0.2); border-radius: 12px; backdrop-filter: blur(10px);">
                        <i class="ti ti-file-certificate" style="font-size: 24px;"></i>
                    </span>
                    <span>Adhérents par Police</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.9;"></button>
            </div>

            <!-- Body -->
            <div class="modal-body" style="flex: 1; overflow-y: auto; overflow-x: hidden; min-height: 0; background: #f8f9fa; padding: 1.5rem;">

                <!-- Filtres Section -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <div class="card-body p-4">
                        <h6 class="card-title mb-4 d-flex align-items-center" style="color: #f5576c; font-weight: 600;">
                            <i class="ti ti-filter me-2"></i> Sélection des polices
                        </h6>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold" style="color: #495057;">
                                    <i class="ti ti-file-certificate me-1"></i> Police(s)
                                    <span class="text-danger">*</span>
                                </label>
                                <select id="polrempl_police_modal" class="form-select select2" multiple style="width: 100%; border-radius: 8px; border: 2px solid #e9ecef;">
                                    <option value="">-- Sélectionner --</option>
                                </select>
                                <small class="text-muted mt-2 d-block">
                                    <i class="ti ti-info-circle me-1"></i> Recherchez par nom du client ou numcli, puis sélectionnez une ou plusieurs polices
                                </small>
                            </div>
                        </div>

                        {{-- <div class="col-sm-5 col-md-5">
                            <label class="form-label">Clients (pub=1)</label>
                            <select id="numcli_police_modal" class="form-select select2" multiple></select>
                            <small class="text-muted">Tous les clients publiés (optionnel)</small>
                        </div> --}}
                        {{-- <div class="col-sm-2 col-md-2">
                            <button class="btn btn-success w-100" onclick="chargerAdherentsAuto()">Rafraîchir</button>
                        </div> --}}
                    </div>
                </div>

                <!-- Résultats Section -->
                <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="card-title mb-0 d-flex align-items-center" style="color: #f5576c; font-weight: 600;">
                                <i class="ti ti-users me-2"></i> Liste des adhérents
                            </h6>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-success btn-sm d-flex align-items-center" onclick="exporterAdherentsPoliceCsvModal()" style="border-radius: 8px; padding: 0.5rem 1rem; font-weight: 600;">
                                    <i class="ti ti-file-type-csv me-2"></i> Exporter CSV
                                </button>
                                <button type="button" class="btn btn-primary btn-sm d-flex align-items-center" onclick="imprimer_adherents_police()" style="border-radius: 8px; padding: 0.5rem 1rem; font-weight: 600; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);">
                                    <i class="ti ti-printer me-2"></i> Imprimer l'état
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive" style="border-radius: 8px; overflow: hidden;">
                            <table class="table table-hover table-sm mb-0" id="tableau_adherents_police" style="font-size: 13px;">
                                <thead style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                                    <tr>
                                        <th style="border: none; padding: 12px; font-weight: 600;">
                                            <i class="ti ti-id me-1"></i> Matricule
                                        </th>
                                        <th style="border: none; padding: 12px; font-weight: 600;">
                                            <i class="ti ti-user-circle me-1"></i> Nom
                                        </th>
                                        <th style="border: none; padding: 12px; font-weight: 600;">
                                            <i class="ti ti-phone me-1"></i> Téléphone
                                        </th>
                                        <th style="border: none; padding: 12px; font-weight: 600;">
                                            <i class="ti ti-cash me-1"></i> Prime
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_adherents_police" style="background: white;">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted" style="padding: 3rem;">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ti ti-search" style="font-size: 48px; opacity: 0.3; margin-bottom: 1rem;"></i>
                                                <span style="font-size: 14px;">Sélectionnez une police pour afficher les adhérents</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div id="pagination_adherents" class="mt-3"></div>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <div class="modal-footer" style="flex-shrink: 0; border-top: 2px solid #e9ecef; background: white; padding: 1.25rem 1.5rem;">
                <button type="button" class="btn btn-secondary d-flex align-items-center" data-bs-dismiss="modal" style="border-radius: 8px; padding: 0.625rem 1.25rem; font-weight: 600;">
                    <i class="ti ti-x me-2"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animations pour la modal adhérents par police */
    #modalAdherentsPolice .btn {
        transition: all 0.3s ease;
    }

    #modalAdherentsPolice .btn:hover {
        transform: translateY(-2px);
    }

    #modalAdherentsPolice .btn-primary:hover {
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.4);
    }

    /* Style pour le tableau */
    #tableau_adherents_police tbody tr {
        transition: all 0.2s ease;
    }

    #tableau_adherents_police tbody tr:hover:not(:first-child) {
        background: linear-gradient(135deg, #f093fb10 0%, #f5576c10 100%) !important;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    /* Cartes avec effet hover */
    #modalAdherentsPolice .card {
        transition: all 0.3s ease;
    }

    #modalAdherentsPolice .card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }

    /* Select focus */
    #modalAdherentsPolice .form-select:focus {
        border-color: #f5576c;
        box-shadow: 0 0 0 0.25rem rgba(245, 87, 108, 0.15);
    }

    /* Animation pour le modal */
    #modalAdherentsPolice .modal-content {
        animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Style pour les lignes du tableau avec alternance */
    #tableau_adherents_police tbody tr:nth-child(even):not(:first-child) {
        background-color: #f8f9fa;
    }

    #tableau_adherents_police tbody tr:nth-child(odd):not(:first-child) {
        background-color: white;
    }
</style>
<!-- Modal Ajout/Modification Plafond -->
<style>
    /* Modal pro centré et moderne pour ajout/modif plafond pharmacie */
    #modalFormPlafondPharmacie .modal-dialog {
        display: flex;
        align-items: center;
        min-height: calc(100vh - 1rem);
        justify-content: center;
    }
    #modalFormPlafondPharmacie .modal-content {
        border-radius: 18px;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.18);
        border: none;
        background: #f8fafc;
        padding-bottom: 0.5em;
        animation: modalFadeIn 0.4s cubic-bezier(.4,2,.6,1) 1;
    }
    #modalFormPlafondPharmacie .modal-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #fff;
        border-top-left-radius: 18px;
        border-top-right-radius: 18px;
        border-bottom: none;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.08);
        padding-top: 1.1em;
        padding-bottom: 1.1em;
    }
    #modalFormPlafondPharmacie .modal-title {
        font-size: 1.13rem;
        font-weight: 700;
        letter-spacing: 0.01em;
        display: flex;
        align-items: center;
        gap: 0.5em;
    }
    #modalFormPlafondPharmacie .btn-close {
        filter: invert(1);
        opacity: 0.8;
        transition: opacity 0.2s;
    }
    #modalFormPlafondPharmacie .btn-close:hover {
        opacity: 1;
    }
    #modalFormPlafondPharmacie .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.3em;
    }
    #modalFormPlafondPharmacie input.form-control, #modalFormPlafondPharmacie select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        font-size: 1em;
        box-shadow: none;
        transition: border-color 0.2s;
    }
    #modalFormPlafondPharmacie input.form-control:focus, #modalFormPlafondPharmacie select.form-select:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 2px #f59e0b33;
    }
    #modalFormPlafondPharmacie .btn-warning {
        background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        color: #fff;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.08);
        transition: background 0.2s, box-shadow 0.2s;
    }
    #modalFormPlafondPharmacie .btn-warning:hover {
        background: linear-gradient(90deg, #d97706 0%, #f59e0b 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    #modalFormPlafondPharmacie .btn-secondary {
        border-radius: 8px;
        font-weight: 500;
    }
    #modalFormPlafondPharmacie .modal-footer {
        border-bottom-left-radius: 18px;
        border-bottom-right-radius: 18px;
        border-top: none;
        background: #f8fafc;
        padding-top: 0.8em;
        padding-bottom: 1.1em;
    }
    @media (max-width: 600px) {
        #modalFormPlafondPharmacie .modal-dialog {
            min-width: 98vw;
            margin: 0;
        }
        #modalFormPlafondPharmacie .modal-content {
            padding: 0.2em;
        }
        #modalFormPlafondPharmacie .modal-header, #modalFormPlafondPharmacie .modal-footer {
            padding-left: 0.7em;
            padding-right: 0.7em;
        }
    }
</style>
<div class="modal fade" id="modalFormPlafondPharmacie" tabindex="-1" aria-labelledby="modalFormPlafondPharmacieLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formPlafondPharmacie">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalFormPlafondPharmacieLabel">
                        <i class="ti ti-building"></i> Définir le plafond d'une pharmacie
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="code_pharmacie_modal" class="form-label">Pharmacie</label>
                        <select class="select2 form-select form-select-lg" name="code_pharmacie" id="code_pharmacie_modal" required>
                            <option value="">-- Sélectionner une pharmacie --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="plafond_modal" class="form-label">Montant Plafond (F CFA)</label>
                        <input type="number" class="form-control" name="plafond" id="plafond_modal" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning px-4">Enregistrer</button>
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Distributeur SMS -->
<style>
    .distributeur-sms-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .distributeur-sms-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    #modalDistributeurSMS .modal-dialog {
        max-width: 900px;
    }
    #modalDistributeurSMS .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    #modalDistributeurSMS .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }
</style>
<div class="modal fade" id="modalDistributeurSMS" tabindex="-1" aria-labelledby="modalDistributeurSMSLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDistributeurSMSLabel">
                    <i class="ti ti-message-circle"></i> Gestion des Distributeurs SMS
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="ti ti-info-circle"></i>
                    <strong>Information :</strong> Sélectionnez le distributeur SMS à utiliser pour l'envoi des messages.
                    Le distributeur actif sera utilisé par défaut pour tous les envois.
                </div>
                <div id="listeDistributeursSMS">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2">Chargement des distributeurs...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="ti ti-x"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function open_modal_plafonds_pharmacies(){
    $('#modalPlafondsPharmacies').modal('show');
    charger_plafonds_pharmacies();
}

function charger_plafonds_pharmacies(){
    $.get('{{ route("plafond-pharmacie.list") }}', function(resp){
        let plafonds = resp;

        if(resp?.plafonds){
            plafonds = resp.plafonds;
        } else if(resp?.data){
            plafonds = resp.data;
        }

        if(plafonds?.data){
            plafonds = plafonds.data;
        }

        if(!Array.isArray(plafonds) && plafonds && typeof plafonds === 'object'){
            plafonds = Object.values(plafonds);
        }

        afficher_plafonds(Array.isArray(plafonds) ? plafonds : []);
    }).fail(function(){
        console.error('Erreur lors du chargement des plafonds');
        afficher_plafonds([]);
    });
}

function afficher_plafonds(plafonds){
    if(!plafonds || plafonds.length === 0){
        $('#plafonds_pharmacies_tbody').html('<tr><td colspan="4" class="text-center">Aucun plafond défini.</td></tr>');
        return;
    }
    const rows = plafonds.map((p, index) => {
        const nomPharma = p.nompresta || p.code_pharmacie || '';
        const libelcheq = p.libelcheq ? ' (' + p.libelcheq + ')' : '';
        return `
        <tr>
            <td>${index + 1}</td>
            <td>${nomPharma}${libelcheq}<br><small class="text-muted">Code: ${p.code_pharmacie || ''}</small></td>
            <td>${formatNumber(p.plafond || 0)}</td>
            <td class="text-end">
                <button class="btn btn-danger btn-sm" onclick="supprimer_plafond_pharmacie(${p.id})">
                    Supprimer
                </button>
            </td>
        </tr>
        `;
    }).join('');
    $('#plafonds_pharmacies_tbody').html(rows);
}

function formatNumber(num){
    return new Intl.NumberFormat('fr-FR').format(num);
}

function ouvrir_formulaire_plafond(){
    $('#plafond_modal').val('');
    $('#modalFormPlafondPharmacie').modal('show');
    // Charger les prestataires après l'ouverture du modal pour que Select2 fonctionne correctement
    setTimeout(function(){
        charger_prestataires_pharmacie();
    }, 300);
}

function charger_prestataires_pharmacie(){
    $.get('{{ route("plafond-pharmacie.prestataires") }}', function(resp){
        let prestataires = resp;

        if(resp?.prestataires){
            prestataires = resp.prestataires;
        } else if(resp?.data){
            prestataires = resp.data;
        }

        if(prestataires?.data){
            prestataires = prestataires.data;
        }

        if(!Array.isArray(prestataires) && prestataires && typeof prestataires === 'object'){
            prestataires = Object.values(prestataires);
        }

        if(!Array.isArray(prestataires) || prestataires.length === 0){
            return;
        }

        const select = $('#code_pharmacie_modal');

        // Détruire Select2 s'il existe déjà
        if($.fn.select2 && select.hasClass('select2-hidden-accessible')){
            select.select2('destroy');
        }

        // Vider et remplir les options
        select.find('option:not(:first)').remove();
        prestataires.forEach(function(presta){
            const label = presta.codpresta + ' - ' + presta.nompresta + (presta.libelcheq ? ' (' + presta.libelcheq + ')' : '');
            select.append($('<option>', {
                value: presta.codpresta,
                text: label
            }));
        });

        // Initialiser Select2 si disponible
        if($.fn.select2){
            select.select2({
                width: '100%',
                dropdownParent: $('#modalFormPlafondPharmacie'),
                placeholder: 'Sélectionner une pharmacie',
                allowClear: true
            });
        }
    }).fail(function(){
        console.error('Erreur lors du chargement des prestataires');
    });
}

$('#formPlafondPharmacie').on('submit', function(e){
    e.preventDefault();
    const code = $('#code_pharmacie_modal').val().trim();
    const plafond = $('#plafond_modal').val().trim();
    if(!code || !plafond){
        Swal.fire({icon:'error', title:'Renseignez tous les champs'});
        return;
    }
    $.ajax({
        url: '{{ route("plafond-pharmacie.save") }}',
        type: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        data: {
            code_pharmacie: code,
            plafond: plafond,
            _token: '{{csrf_token()}}'
        },
        success: function(resp){
            if(resp.success){
                $('#modalFormPlafondPharmacie').modal('hide');
                charger_plafonds_pharmacies();
                Swal.fire({icon:'success', title: resp.message || 'Plafond enregistré', timer: 1500, showConfirmButton: false});
            } else {
                Swal.fire({icon:'error', title: resp.message || 'Erreur'});
            }
        },
        error: function(xhr){
            if(xhr.status === 200 || xhr.responseJSON?.success){
                $('#modalFormPlafondPharmacie').modal('hide');
                charger_plafonds_pharmacies();
                Swal.fire({icon:'success', title:'Plafond enregistré', timer: 1500, showConfirmButton: false});
            } else {
                const message = xhr.responseJSON?.message || 'Erreur lors de l\'enregistrement';
                Swal.fire({icon:'error', title: message});
            }
        }
    });
});

function supprimer_plafond_pharmacie(id){
    if(!confirm('Supprimer ce plafond ?')) return;
    $.ajax({
        url: '{{ route("plafond-pharmacie.delete", ":id") }}'.replace(':id', id),
        type: 'DELETE',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        data: { _token: '{{csrf_token()}}' },
        success: function(resp){
            if(resp.success){
                charger_plafonds_pharmacies();
                Swal.fire({icon:'success', title: resp.message || 'Plafond supprimé', timer: 1500, showConfirmButton: false});
            } else {
                Swal.fire({icon:'error', title: resp.message || 'Erreur'});
            }
        },
        error: function(xhr){
            if(xhr.status === 200 || xhr.responseJSON?.success){
                charger_plafonds_pharmacies();
                Swal.fire({icon:'success', title:'Plafond supprimé', timer: 1500, showConfirmButton: false});
            } else {
                const message = xhr.responseJSON?.message || 'Erreur lors de la suppression';
                Swal.fire({icon:'error', title: message});
            }
        }
    });
}

// Charger les plafonds au chargement si le modal est ouvert
$('#modalPlafondsPharmacies').on('shown.bs.modal', function(){
    charger_plafonds_pharmacies();
});

// Charger les prestataires quand le modal de formulaire s'ouvre
$('#modalFormPlafondPharmacie').on('shown.bs.modal', function(){
    // S'assurer que Select2 est disponible
    if(typeof $.fn.select2 === 'undefined'){
        // Si Select2 n'est pas chargé, essayer de le charger
        if(typeof formsSelects !== 'undefined'){
            // Le script forms-selects.js devrait initialiser Select2
        }
    }
    charger_prestataires_pharmacie();
});

// Réinitialiser le select quand le modal se ferme
$('#modalFormPlafondPharmacie').on('hidden.bs.modal', function(){
    const select = $('#code_pharmacie_modal');
    if($.fn.select2 && select.hasClass('select2-hidden-accessible')){
        select.val('').trigger('change');
    } else {
        select.val('');
    }
    $('#plafond_modal').val('');
});

// =============== GESTION DISTRIBUTEUR SMS ===============
function ouvrirModalDistributeurSMS(){
    $('#modalDistributeurSMS').modal('show');
    chargerDistributeursSMS();
}

function chargerDistributeursSMS(){
    $.ajax({
        url: '{{ route("distributeur-sms.list") }}',
        type: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function(resp){
            if(resp.success){
                afficherListeDistributeursSMS(resp.data);
            } else {
                Swal.fire({icon:'error', title: resp.message || 'Erreur lors du chargement'});
            }
        },
        error: function(xhr){
            const message = xhr.responseJSON?.message || 'Erreur lors du chargement des distributeurs';
            Swal.fire({icon:'error', title: message});
        }
    });
}

function afficherListeDistributeursSMS(distributeurs){
    let html = '';
    if(!distributeurs || distributeurs.length === 0){
        html = '<div class="alert alert-info">Aucun distributeur SMS disponible</div>';
    } else {
        distributeurs.forEach(function(dist){
            const isActive = dist.is_active ? 'bg-success' : 'bg-secondary';
            const badgeText = dist.is_active ? 'Actif' : 'Inactif';
            const iconClass = getIconByMethode(dist.methode);

            html += `
                <div class="card mb-3 distributeur-sms-card" style="border-left: 4px solid ${dist.is_active ? '#28a745' : '#6c757d'};">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-1 text-center">
                                <i class="${iconClass} ti-lg"></i>
                            </div>
                            <div class="col-md-7">
                                <h5 class="mb-1">
                                    <strong>${dist.libelle}</strong>
                                    <span class="badge ${isActive} ms-2">${badgeText}</span>
                                </h5>
                                <p class="text-muted mb-0">
                                    <small>
                                        <i class="ti ti-user"></i> ${dist.login} |
                                        <i class="ti ti-id"></i> ${dist.idsender} |
                                        <i class="ti ti-link"></i> ${truncateUrl(dist.base_url)}
                                    </small>
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <button class="btn btn-sm ${ dist.is_active ? 'btn-secondary' : 'btn-success'} ms-2"
                                    onclick="basculerDistributeurSMS(${dist.id})"
                                    ${dist.is_active ? 'disabled' : ''}>
                                    <i class="ti ti-check"></i> ${dist.is_active ? 'Sélectionné' : 'Sélectionner'}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
    }
    $('#listeDistributeursSMS').html(html);
}

function basculerDistributeurSMS(id){
    Swal.fire({
        title: 'Confirmation',
        text: 'Voulez-vous basculer vers ce distributeur SMS ?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Oui, basculer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if(result.isConfirmed){
            $.ajax({
                url: '{{ route("distributeur-sms.switch") }}',
                type: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                data: {
                    id: id,
                    _token: '{{csrf_token()}}'
                },
                success: function(resp){
                    if(resp.success){
                        Swal.fire({icon:'success', title: resp.message || 'Distributeur SMS changé avec succès', timer: 2000, showConfirmButton: false});
                        chargerDistributeursSMS();
                    } else {
                        Swal.fire({icon:'error', title: resp.message || 'Erreur lors du changement'});
                    }
                },
                error: function(xhr){
                    const message = xhr.responseJSON?.message || 'Erreur lors du changement de distributeur';
                    Swal.fire({icon:'error', title: message});
                }
            });
        }
    });
}

function getIconByMethode(methode){
    const icons = {
        1: 'ti ti-message-circle',
        2: 'ti ti-message-dots',
        3: 'ti ti-message-2',
        4: 'ti ti-messages',
        5: 'ti ti-message-plus'
    };
    return icons[methode] || 'ti ti-message';
}

function truncateUrl(url){
    if(!url) return '';
    return url.length > 40 ? url.substring(0, 40) + '...' : url;
}


    // ====== NOUVEAU: Adhérents par Commerciaux ======
    window.adherentsCommerciauxData = window.adherentsCommerciauxData || [];
    var adherentsCommerciauxData = window.adherentsCommerciauxData;

    function open_modal_adherents_commerciaux(){
        $('#tbody_adherents_commerciaux').html('<tr><td colspan="4" class="text-center text-muted">Sélectionnez un client et une période...</td></tr>');
        chargerClientsPubliesCommerciaux();
        $('#modalAdherentsCommerciaux').modal('show');
    }

    function chargerClientsPubliesCommerciaux(){
        $.get('clients_pub', function(resp){
            if(resp.success){
                const select = $('#numcli_commerciaux_modal');
                select.html('');
                (resp.clients||[]).forEach(function(c){
                    select.append('<option value="'+(c.numcli||'')+'">'+(c.nomcli||'')+' ('+(c.numcli||'')+')</option>');
                });
                if($.fn.select2){
                    if(select.hasClass('select2-hidden-accessible')){
                        select.select2('destroy');
                    }
                    select.select2({
                        width:'100%',
                        dropdownParent: $('#modalAdherentsCommerciaux'),
                        placeholder: 'Sélectionner un ou plusieurs clients',
                        closeOnSelect: false,
                        allowClear: true
                    });
                }
            }
        });
    }

    function selectionnerTousLesClients(){
        const select = $('#numcli_commerciaux_modal');
        select.find('option').prop('selected', true);
        select.trigger('change');
    }

    function deselectionnerTousLesClients(){
        const select = $('#numcli_commerciaux_modal');
        select.val(null);
        select.trigger('change');
    }

    var moisListeGlobal = window.moisListeGlobal || [];
    window.moisListeGlobal = moisListeGlobal;

    function chargerAdherentsCommerciaux(){
        const numcliArray = $('#numcli_commerciaux_modal').val() || [];
        const dateDebut = $('#date_debut_commerciaux').val();
        const dateFin = $('#date_fin_commerciaux').val();
        const tbody = $('#tbody_adherents_commerciaux');
        const thead = $('#thead_adherents_commerciaux');

        if(!numcliArray || numcliArray.length === 0){
            Swal.fire({icon:'error', title:'Veuillez sélectionner au moins un client'});
            return;
        }

        if(!dateDebut || !dateFin){
            Swal.fire({icon:'error', title:'Veuillez renseigner les deux dates (début et fin)'});
            return;
        }

        tbody.html('<tr><td colspan="15" class="text-center"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Chargement...</td></tr>');

        $.post('adherents_par_commerciaux', {
            numcli: numcliArray,
            date_debut: dateDebut,
            date_fin: dateFin,
            _token: '{{csrf_token()}}'
        }, function(resp){
            if(resp.success){
                adherentsCommerciauxData = resp.commerciaux || [];
                moisListeGlobal = resp.mois_liste || [];
                window.moisListeGlobal = moisListeGlobal;
                afficherAdherentsCommerciaux();
            } else {
                tbody.html('<tr><td colspan="15" class="text-center text-danger">'+(resp.message||'Erreur lors du chargement')+'</td></tr>');
                Swal.fire({icon:'error', title: resp.message||'Erreur lors du chargement'});
            }
        }).fail(function(){
            tbody.html('<tr><td colspan="15" class="text-center text-danger">Erreur de chargement</td></tr>');
            Swal.fire({icon:'error', title:'Erreur lors du chargement'});
        });
    }

    function afficherAdherentsCommerciaux(){
        const tbody = $('#tbody_adherents_commerciaux');
        const thead = $('#thead_adherents_commerciaux');
        const nbColonnes = 3 + moisListeGlobal.length + 1; // N° + Nom + Code + Mois + Total

        if(!adherentsCommerciauxData || adherentsCommerciauxData.length === 0){
            tbody.html('<tr><td colspan="' + nbColonnes + '" class="text-center text-muted">Aucun commercial trouvé pour cette période</td></tr>');
            return;
        }

        // Générer l'en-tête dynamique avec les mois
        let theadHtml = '<tr>' +
            '<th style="text-align: center; width: 50px;">#</th>' +
            '<th style="color:#fff;">Commercial</th>' +
            '<th style="color:#fff;">Code</th>';

        const moisNoms = ['JAN', 'FEV', 'MAR', 'AVR', 'MAI', 'JUN', 'JUL', 'AOU', 'SEP', 'OCT', 'NOV', 'DEC'];

        moisListeGlobal.forEach(function(mois) {
            const parts = mois.split('-');
            const annee = parts[0];
            const moisNum = parseInt(parts[1]) - 1;
            const moisNom = moisNoms[moisNum];
            theadHtml += '<th style="text-align: center; color:#fff;">' + moisNom + '<br><small>' + annee + '</small></th>';
        });

        theadHtml += '<th style="text-align: center; background-color: #58b8e5; color: white;">Total</th>' +
            '</tr>';

        thead.html(theadHtml);

        // Générer le corps du tableau
        let html = '';
        let totauxParMois = {};
        let totalGeneral = 0;

        // Initialiser les totaux par mois
        moisListeGlobal.forEach(function(mois) {
            totauxParMois[mois] = 0;
        });

        // Calculer le total pour chaque commercial et trier par ordre décroissant
        const commerciauxAvecTotal = adherentsCommerciauxData
            .filter(function(commercial) {
                // Ignorer les commerciaux sans code ou avec SANS_COMMERCIAL
                return commercial.codcom &&
                       commercial.codcom !== 'SANS_COMMERCIAL' &&
                       commercial.codcom !== 'N/A';
            })
            .map(function(commercial) {
                let totalCommercial = 0;
                moisListeGlobal.forEach(function(mois) {
                    totalCommercial += commercial.adherents_par_mois[mois] || 0;
                });
                return {
                    ...commercial,
                    total: totalCommercial
                };
            })
            .sort(function(a, b) {
                return b.total - a.total; // Tri décroissant (du plus grand au plus petit)
            });

        let indexCouleur = 0;
        commerciauxAvecTotal.forEach(function(commercial, index){
            const couleurs = ['#e3f2fd', '#f3e5f5', '#e8f5e9', '#fce4ec', '#fff3e0'];
            const color = couleurs[indexCouleur % couleurs.length];
            indexCouleur++;

            html += '<tr style="background-color: ' + color + ';">';
            html += '<td style="text-align: center; font-weight: bold; font-size: 14px;">' + (index + 1) + '</td>';
            html += '<td><strong>' + (commercial.nomcom || 'Non défini') + '</strong></td>';
            html += '<td><code>' + commercial.codcom + '</code></td>';

            moisListeGlobal.forEach(function(mois) {
                const nombre = commercial.adherents_par_mois[mois] || 0;
                html += '<td style="text-align: center;' + (nombre > 0 ? ' font-weight: bold;' : '') + '">' + nombre + '</td>';
                totauxParMois[mois] += nombre;
            });

            totalGeneral += commercial.total;
            html += '<td style="text-align: center; background-color: #d4edda; font-weight: bold;">' + commercial.total + '</td>';
            html += '</tr>';
        });

        // Ligne de total
        html += '<tr style="background-color: #58b8e5; color: white; font-weight: bold;">';
        html += '<td colspan="3" style="text-align: center;">TOTAL</td>';

        moisListeGlobal.forEach(function(mois) {
            html += '<td style="text-align: center;">' + totauxParMois[mois] + '</td>';
        });

        html += '<td style="text-align: center;">' + totalGeneral + '</td>';
        html += '</tr>';

        tbody.html(html);
    }

    $(document).on('change', '#numcli_commerciaux_modal', function(){
        // Vous pouvez déclencher un chargement automatique ici si besoin
    });

    function imprimer_adherents_commerciaux(){
        if(!adherentsCommerciauxData || adherentsCommerciauxData.length === 0){
            Swal.fire({icon:'warning', title:'Aucune donnée à imprimer'});
            return;
        }

        const clientsArray = $('#numcli_commerciaux_modal').val() || [];
        const clientsLabels = clientsArray.map(c => $('#numcli_commerciaux_modal option[value="' + c + '"]').text()).join(', ');
        const dateDebut = $('#date_debut_commerciaux').val();
        const dateFin = $('#date_fin_commerciaux').val();
        const dateImpression = new Date().toLocaleString('fr-FR');

        const moisNoms = ['JAN', 'FEV', 'MAR', 'AVR', 'MAI', 'JUN', 'JUL', 'AOU', 'SEP', 'OCT', 'NOV', 'DEC'];

        // Générer l'en-tête du tableau
        let theadHtml = '<tr style="background-color: #58b8e5; color: white;">' +
            '<th style="border: 1px solid #ddd; padding: 8px; text-align: center;">#</th>' +
            '<th style="border: 1px solid #ddd; padding: 8px;">Commercial</th>' +
            '<th style="border: 1px solid #ddd; padding: 8px;">Code</th>';

        moisListeGlobal.forEach(function(mois) {
            const parts = mois.split('-');
            const annee = parts[0];
            const moisNum = parseInt(parts[1]) - 1;
            const moisNom = moisNoms[moisNum];
            theadHtml += '<th style="border: 1px solid #ddd; padding: 8px; text-align: center;">' + moisNom + '<br>' + annee + '</th>';
        });

        theadHtml += '<th style="border: 1px solid #ddd; padding: 8px; text-align: center; background-color: #2f1c9c;">Total</th>' +
            '</tr>';

        // Calculer le total pour chaque commercial et trier
        const commerciauxAvecTotal = adherentsCommerciauxData
            .filter(function(commercial) {
                return commercial.codcom &&
                       commercial.codcom !== 'SANS_COMMERCIAL' &&
                       commercial.codcom !== 'N/A';
            })
            .map(function(commercial) {
                let totalCommercial = 0;
                moisListeGlobal.forEach(function(mois) {
                    totalCommercial += commercial.adherents_par_mois[mois] || 0;
                });
                return {
                    ...commercial,
                    total: totalCommercial
                };
            })
            .sort(function(a, b) {
                return b.total - a.total;
            });

        // Générer le corps du tableau avec couleurs
        let tbodyHtml = '';
        let totauxParMois = {};
        let totalGeneral = 0;

        moisListeGlobal.forEach(function(mois) {
            totauxParMois[mois] = 0;
        });

        const couleurs = ['#e3f2fd', '#f3e5f5', '#e8f5e9', '#fce4ec', '#fff3e0'];
        commerciauxAvecTotal.forEach(function(commercial, index) {
            const color = couleurs[index % couleurs.length];
            tbodyHtml += '<tr style="background-color: ' + color + ';">';
            tbodyHtml += '<td style="border: 1px solid #ddd; padding: 8px; text-align: center; font-weight: bold;">' + (index + 1) + '</td>';
            tbodyHtml += '<td style="border: 1px solid #ddd; padding: 8px;"><strong>' + (commercial.nomcom || 'Non défini') + '</strong></td>';
            tbodyHtml += '<td style="border: 1px solid #ddd; padding: 8px;"><code>' + commercial.codcom + '</code></td>';

            moisListeGlobal.forEach(function(mois) {
                const nombre = commercial.adherents_par_mois[mois] || 0;
                tbodyHtml += '<td style="border: 1px solid #ddd; padding: 8px; text-align: center;' + (nombre > 0 ? ' font-weight: bold;' : '') + '">' + nombre + '</td>';
                totauxParMois[mois] += nombre;
            });

            totalGeneral += commercial.total;
            tbodyHtml += '<td style="border: 1px solid #ddd; padding: 8px; text-align: center; background-color: #d4edda; font-weight: bold;">' + commercial.total + '</td>';
            tbodyHtml += '</tr>';
        });

        // Ligne de total
        tbodyHtml += '<tr style="background-color: #58b8e5; color: white; font-weight: bold;">';
        tbodyHtml += '<td colspan="3" style="border: 1px solid #ddd; padding: 8px; text-align: center;">TOTAL</td>';

        moisListeGlobal.forEach(function(mois) {
            tbodyHtml += '<td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' + totauxParMois[mois] + '</td>';
        });

        tbodyHtml += '<td style="border: 1px solid #ddd; padding: 8px; text-align: center; background-color: #2f1c9c;">' + totalGeneral + '</td>';
        tbodyHtml += '</tr>';

        const contenuImpression = `
            <html>
            <head>
                <meta charset="UTF-8">
                <title>État des Adhérents par Commerciaux</title>
                <style>
                    @page { margin: 20mm; }
                    body { font-family: Arial, sans-serif; font-size: 11px; }
                    .header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #58b8e5; padding-bottom: 15px; }
                    .logo { max-width: 150px; margin-bottom: 10px; }
                    h1 { color: #2f1c9c; margin: 10px 0; font-size: 20px; }
                    .info { margin: 15px 0; padding: 10px; background-color: #f8f9fa; border-left: 4px solid #58b8e5; }
                    .info strong { color: #2f1c9c; }
                    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                    th, td { border: 1px solid #ddd; padding: 8px; }
                    th { background-color: #58b8e5; color: white; font-weight: bold; }
                    .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #666; border-top: 1px solid #ddd; padding-top: 10px; }
                    @media print {
                        .no-print { display: none; }
                        body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <img src="{{ asset('thm/img/logoweb.png') }}" alt="Logo" class="logo" onerror="this.style.display='none'">
                    <h1>État des Adhérents par Commerciaux</h1>
                </div>
                <div class="info">

                    <p><strong>Période :</strong> du ${new Date(dateDebut).toLocaleDateString('fr-FR')} au ${new Date(dateFin).toLocaleDateString('fr-FR')}</p>

                </div>
                <table>
                    <thead>
                        ${theadHtml}
                    </thead>
                    <tbody>
                        ${tbodyHtml}
                    </tbody>
                </table>
                <div class="footer">
                    <p>Document généré le ${dateImpression}</p>
                    <p>Système de Gestion - Tous droits réservés</p>
                </div>
            </body>
            </html>
        `;

        const fenetre = window.open('', 'impression', 'width=1000,height=700');
        fenetre.document.write(contenuImpression);
        fenetre.document.close();
        setTimeout(() => { fenetre.print(); }, 500);
    }

    function exporter_excel_adherents_commerciaux(){
        if(!adherentsCommerciauxData || adherentsCommerciauxData.length === 0){
            Swal.fire({icon:'warning', title:'Aucune donnée à exporter'});
            return;
        }

        const clientsArray = $('#numcli_commerciaux_modal').val() || [];
        const dateDebut = $('#date_debut_commerciaux').val();
        const dateFin = $('#date_fin_commerciaux').val();

        // Créer un formulaire pour envoyer les données au serveur
        const form = $('<form>', {
            method: 'POST',
            action: 'export_adherents_commerciaux_excel',
            target: '_blank'
        });

        form.append($('<input>', { type: 'hidden', name: '_token', value: '{{csrf_token()}}' }));
        form.append($('<input>', { type: 'hidden', name: 'numcli', value: JSON.stringify(clientsArray) }));
        form.append($('<input>', { type: 'hidden', name: 'date_debut', value: dateDebut }));
        form.append($('<input>', { type: 'hidden', name: 'date_fin', value: dateFin }));
        form.append($('<input>', { type: 'hidden', name: 'data', value: JSON.stringify(adherentsCommerciauxData) }));
        form.append($('<input>', { type: 'hidden', name: 'mois_liste', value: JSON.stringify(moisListeGlobal) }));

        $('body').append(form);
        form.submit();
        form.remove();
    }

    function exporter_excel_adherents_commerciaux(){
        if(!adherentsCommerciauxData || adherentsCommerciauxData.length === 0){
            Swal.fire({icon:'warning', title:'Aucune donnée à exporter'});
            return;
        }

        const clientsArray = $('#numcli_commerciaux_modal').val() || [];
        const dateDebut = $('#date_debut_commerciaux').val();
        const dateFin = $('#date_fin_commerciaux').val();

        // Créer un formulaire pour envoyer les données au serveur
        const form = $('<form>', {
            method: 'POST',
            action: 'export_adherents_commerciaux_excel',
            target: '_blank'
        });

        form.append($('<input>', { type: 'hidden', name: '_token', value: '{{csrf_token()}}' }));
        form.append($('<input>', { type: 'hidden', name: 'numcli', value: JSON.stringify(clientsArray) }));
        form.append($('<input>', { type: 'hidden', name: 'date_debut', value: dateDebut }));
        form.append($('<input>', { type: 'hidden', name: 'date_fin', value: dateFin }));
        form.append($('<input>', { type: 'hidden', name: 'data', value: JSON.stringify(adherentsCommerciauxData) }));
        form.append($('<input>', { type: 'hidden', name: 'mois_liste', value: JSON.stringify(moisListeGlobal) }));

        $('body').append(form);
        form.submit();
        form.remove();
    }
    // Styles CSS pour corriger l'affichage de Select2 dans les modals
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .modal .select2-container--open { z-index: 9999 !important; }
            .modal .select2-dropdown { z-index: 9999 !important; }
            .modal .select2-results { z-index: 9999 !important; }
            .modal .select2-search { z-index: 9999 !important; }
        `)
        .appendTo('head');



    let policesActivesCache = [];

    // Examen: génération et enregistrement
    function genererCodeExamenAutoParam() {
        const libelle = ($('#denomination_examen').val()||'').trim();
        const famille = $('#codfamexam').val();
        if (!libelle || !famille) return;
        const prefix = famille.toUpperCase();
        let suffix = '';
        const lib = libelle.toLowerCase();
        const mapMots = { b:['hemogramme','glycemie','uree','bilan','sang','urine'], y:['echo','echographie','irm','scanner','tdm','radio'], z:['echo','echographie','irm','scanner','tdm','radio'] };
        const liste = mapMots[prefix.toLowerCase()] || [];
        for (const mot of liste) { if (lib.includes(mot)) { suffix = mot.substring(0, 2).toUpperCase(); break; } }
        if (!suffix) {
            const mots = libelle.split(' ').filter(m=>m.length>0);
            suffix = (mots.length===1? mots[0].substring(0, 2) : mots.map(m=>m[0]).join('').substring(0,2)).toUpperCase();
        }
        $('#numexam').val(prefix + suffix);
        if (prefix === 'B') $('#codgaran_examen').val('B'); else $('#codgaran_examen').val('Z');
    }
    $(document).on('input', '#denomination_examen', function(){ if (!$('#numexam').val()) setTimeout(genererCodeExamenAutoParam, 400); });
    $(document).on('change', '#codfamexam', function(){ if (!$('#numexam').val()) genererCodeExamenAutoParam(); });
    $(document).on('click', '#btnGenererCodeExamen', genererCodeExamenAutoParam);

    function open_modal_adherents_police(){
        $('#tbody_adherents_police').html('<tr><td colspan="4" class="text-center text-muted">Sélectionnez une police et client...</td></tr>');
        chargerClientsPublies();
        chargerPolicesActives();
        $('#modalAdherentsPolice').modal('show');
    }

    let adherentsData = [];
    let numeroRequeteAdherents = 0;
    window.paginationEtat = window.paginationEtat || { currentPage: 1, itemsPerPage: 10 };
    var paginationEtat = window.paginationEtat;

    function chargerAdherentsPolice(){
        const numcli = $('#numcli_police_modal').val()||'';
        const policesArray = $('#polrempl_police_modal').val() || [];
        const tbody = $('#tbody_adherents_police');
        if(!policesArray || policesArray.length === 0){
            Swal.fire({icon:'error', title:'Sélectionnez au moins une police'});
            return;
        }
        const requeteCourante = ++numeroRequeteAdherents;
        adherentsData = [];
        tbody.html('<tr><td colspan="4" class="text-center"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Chargement...</td></tr>');
        $.post('adherents_par_police', { numcli, polices: policesArray, _token: '{{csrf_token()}}' }, function(resp){
            if(requeteCourante !== numeroRequeteAdherents) return;
            if(resp.success){
                adherentsData = resp.adherents || [];
                if(adherentsData.length === 0){
                    tbody.html('<tr><td colspan="4" class="text-center text-muted">Aucun adhérent trouvé</td></tr>');
                    $('#pagination_adherents').html('');
                    return;
                }
                paginationEtat.currentPage = 1;
                afficherPageAdherents(1);
            } else {
                tbody.html('<tr><td colspan="4" class="text-center text-danger">'+(resp.message||'Erreur lors du chargement')+'</td></tr>');
                Swal.fire({icon:'error', title: resp.message||'Erreur lors du chargement'});
            }
        }).fail(function(){
            if(requeteCourante !== numeroRequeteAdherents) return;
            tbody.html('<tr><td colspan="4" class="text-center text-danger">Erreur de chargement</td></tr>');
            Swal.fire({icon:'error', title:'Erreur lors du chargement'});
        });
    }

    function afficherPageAdherents(pageNum){
        const itemsPerPage = paginationEtat.itemsPerPage;
        const startIndex = (pageNum - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const adherentsPage = adherentsData.slice(startIndex, endIndex);

        const tbody = $('#tbody_adherents_police');

        // Grouper par police
        const grouped = {};
        adherentsPage.forEach(function(a){
            const pol = a.polrempl || 'UNKNOWN';
            if(!grouped[pol]) grouped[pol] = [];
            grouped[pol].push(a);
        });

        // Générer HTML groupé par police
        let html = '';
        const couleurs = ['#e3f2fd', '#f3e5f5', '#e8f5e9', '#fce4ec', '#fff3e0'];
        let colorIdx = 0;

        Object.keys(grouped).sort().forEach(function(police){
            const color = couleurs[colorIdx % couleurs.length];
            const adherentsDuPolice = grouped[police];
            const nomPolice = $('#polrempl_police_modal option[value="' + police + '"]').text() || police;

            // En-tête de la police
            html += '<tr style="background-color: ' + color + '; border: 2px solid #58b8e5;">' +
                '<td colspan="4"><strong style="font-size: 13px;"><i class="ti ti-shield-check" style="color: #58b8e5; margin-right: 5px;"></i>' +
                nomPolice + ' (' + adherentsDuPolice.length + ' adhérent' + (adherentsDuPolice.length > 1 ? 's' : '') + ')</strong></td>' +
                '</tr>';

            // Ligne vide
            html += '<tr style="background-color: ' + color + '; height: 3px; border: none;"><td colspan="4"></td></tr>';

            // Adhérents de cette police
            adherentsDuPolice.forEach(function(a){
                const echapper = function(valeur){ return $('<div>').text(valeur == null ? '' : String(valeur)).html(); };
                html += '<tr style="background-color: ' + color + '; border-left: 4px solid #58b8e5;">' +
                    '<td><code>' + echapper(a.matricule) + '</code></td>' +
                    '<td><strong>' + echapper(a.nomassure) + '</strong></td>' +
                    '<td>' + echapper(a.tel) + '</td>' +
                    '<td class="text-end">' + echapper(a.primeprelve) + '</td>' +
                    '</tr>';
            });

            // Ligne séparatrice
            html += '<tr style="height: 8px; border: none;"><td colspan="4"></td></tr>';
            colorIdx++;
        });

        tbody.html(html);

        // Générer la pagination
        genererPaginationAdherents(pageNum);
    }

    function genererPaginationAdherents(currentPage){
        const itemsPerPage = paginationEtat.itemsPerPage;
        const totalPages = Math.ceil(adherentsData.length / itemsPerPage);
        const paginationDiv = $('#pagination_adherents');

        let paginationHtml = '<div class="d-flex justify-content-between align-items-center mt-3"><div class="text-muted">Affichage <strong>' + ((currentPage-1)*itemsPerPage + 1) + '</strong> à <strong>' + Math.min(currentPage * itemsPerPage, adherentsData.length) + '</strong> sur <strong>' + adherentsData.length + '</strong></div>';

        paginationHtml += '<nav><ul class="pagination mb-0">';

        // Bouton précédent
        if(currentPage > 1){
            paginationHtml += '<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="afficherPageAdherents(' + (currentPage - 1) + ')"><i class="ti ti-chevron-left"></i> Précédent</a></li>';
        } else {
            paginationHtml += '<li class="page-item disabled"><span class="page-link"><i class="ti ti-chevron-left"></i> Précédent</span></li>';
        }

        // Pages
        const maxPages = 5;
        let startPage = Math.max(1, currentPage - Math.floor(maxPages / 2));
        let endPage = Math.min(totalPages, startPage + maxPages - 1);
        if(endPage - startPage < maxPages - 1){
            startPage = Math.max(1, endPage - maxPages + 1);
        }

        if(startPage > 1){
            paginationHtml += '<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="afficherPageAdherents(1)">1</a></li>';
            if(startPage > 2){
                paginationHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        for(let i = startPage; i <= endPage; i++){
            if(i === currentPage){
                paginationHtml += '<li class="page-item active"><span class="page-link">' + i + '</span></li>';
            } else {
                paginationHtml += '<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="afficherPageAdherents(' + i + ')\">' + i + '</a></li>';
            }
        }

        if(endPage < totalPages){
            if(endPage < totalPages - 1){
                paginationHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            paginationHtml += '<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="afficherPageAdherents(' + totalPages + ')\">' + totalPages + '</a></li>';
        }

        // Bouton suivant
        if(currentPage < totalPages){
            paginationHtml += '<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="afficherPageAdherents(' + (currentPage + 1) + ')">Suivant <i class="ti ti-chevron-right"></i></a></li>';
        } else {
            paginationHtml += '<li class="page-item disabled"><span class="page-link">Suivant <i class="ti ti-chevron-right"></i></span></li>';
        }

        paginationHtml += '</ul></nav></div>';
        paginationDiv.html(paginationHtml);
    }

    function initialiserSelect2(select, parent, placeholder){
        if($.fn.select2){
            if(select.hasClass('select2-hidden-accessible')){
                select.select2('destroy');
            }
            select.select2({ width:'100%', dropdownParent: parent, placeholder: placeholder });
        }
    }

    function chargerPolicesActives(){
        const select = $('#polrempl_police_modal');
        const previous = select.val();
        select.html('<option value="">Chargement...</option>');
        $.post('polices_actives', { _token: '{{csrf_token()}}' }, function(resp){
            if(resp.success){
                policesActivesCache = resp.polices || [];
                select.html('<option value="">-- Sélectionner --</option>');
                policesActivesCache.forEach(function(p){
                    const label = (p.polrempl||'') + ' - ' + (p.nomcli||'') + ' (' + (p.numcli||'') + ')';
                    select.append(new Option(label, p.polrempl || ''));
                });
                initialiserSelect2(select, $('#modalAdherentsPolice'), 'Sélectionner une police');
                if(previous){ select.val(previous).trigger('change'); }
            } else {
                select.html('<option value="">Erreur lors du chargement</option>');
            }
        }).fail(function(){
            select.html('<option value="">Erreur lors du chargement</option>');
        });
    }

    function chargerClientsPublies(){
        $.get('clients_pub', function(resp){
            if(resp.success){
                const select = $('#numcli_police_modal');
                const prevVal = select.val() || [];
                select.html('');
                (resp.clients||[]).forEach(function(c){
                    select.append('<option value="'+(c.numcli||'')+'">'+$(c.nomcli||'')+' ('+(c.numcli||'')+')</option>');
                });
                initialiserSelect2(select, $('#modalAdherentsPolice'), 'Clients (pub=1)');
                if(prevVal.length > 0) { select.val(prevVal).trigger('change'); }
            }
        });
    }

    function chargerAdherentsAuto(){
        const policesArray = $('#polrempl_police_modal').val() || [];
        if(!policesArray || policesArray.length === 0) return;
        chargerAdherentsPolice();
    }

    $(document).on('change', '#polrempl_police_modal', function(){
        chargerClientsPublies();
        setTimeout(chargerAdherentsAuto, 300);
    });

    function exporterAdherentsPoliceCsvModal(){
        if(!adherentsData || adherentsData.length === 0){
            Swal.fire({icon:'warning', title:'Aucune donnée à exporter'});
            return;
        }

        const lignes = [['Matricule', 'Nom', 'Téléphone', 'Prime']].concat(
            adherentsData.map(function(adherent){
                return [adherent.matricule, adherent.nomassure, adherent.tel, adherent.primeprelve];
            })
        );
        const csv = '\uFEFF' + lignes.map(function(ligne){
            return ligne.map(function(valeur){
                const texte = String(valeur == null ? '' : valeur);
                const securise = /^[=+\-@\t\r]/.test(texte) ? "'" + texte : texte;
                return '"' + securise.replace(/"/g, '""') + '"';
            }).join(';');
        }).join('\r\n');
        const lien = document.createElement('a');
        const urlCsv = URL.createObjectURL(new Blob([csv], {type: 'text/csv;charset=utf-8;'}));
        lien.href = urlCsv;
        lien.download = 'adherents-par-police-' + new Date().toISOString().slice(0, 10) + '.csv';
        document.body.appendChild(lien);
        lien.click();
        lien.remove();
        setTimeout(function(){ URL.revokeObjectURL(urlCsv); }, 1000);
    }

    function imprimer_adherents_police(){
        const policesArray = $('#polrempl_police_modal').val() || [];
        if(!policesArray || policesArray.length === 0){
            Swal.fire({icon:'error', title:'Sélectionnez au moins une police'});
            return;
        }

        // Vérifier qu'il y a des données à imprimer
        if(!adherentsData || adherentsData.length === 0){
            Swal.fire({icon:'warning', title:'Aucune donnée à imprimer'});
            return;
        }

        const maintenant = new Date();
        const dateImpression = maintenant.toLocaleString('fr-FR');
        const echapperHtml = function(valeur){
            return $('<div>').text(valeur == null ? '' : String(valeur)).html();
        };
        const policesLabels = policesArray.map(function(police){
            return $('#polrempl_police_modal option').filter(function(){
                return this.value === String(police);
            }).text().trim();
        }).filter(Boolean);
        const groupes = new Map();
        adherentsData.forEach(function(adherent){
            const police = String(adherent.polrempl || 'Non renseignée');
            if(!groupes.has(police)){
                groupes.set(police, []);
            }
            groupes.get(police).push(adherent);
        });

        let numero = 0;
        let contenuAdherents = '';
        Array.from(groupes.keys()).sort(function(a, b){
            return a.localeCompare(b, 'fr', {numeric: true});
        }).forEach(function(police){
            const adherentsDuPolice = groupes.get(police);
            const nomPolice = $('#polrempl_police_modal option').filter(function(){
                return this.value === String(police);
            }).text().trim() || police;

            contenuAdherents += '<tr class="group-heading"><th colspan="4">' +
                echapperHtml(nomPolice) + ' <span>— ' + adherentsDuPolice.length +
                ' adhérent' + (adherentsDuPolice.length > 1 ? 's' : '') + '</span></th></tr>';

            adherentsDuPolice.forEach(function(adherent){
                numero++;
                contenuAdherents += '<tr>' +
                    '<td>' + echapperHtml(adherent.matricule) + '</td>' +
                    '<td class="name">' + echapperHtml(adherent.nomassure) + '</td>' +
                    '<td>' + echapperHtml(adherent.tel) + '</td>' +
                    '<td class="amount">' + echapperHtml(adherent.primeprelve) + '</td>' +
                    '</tr>';
            });
        });

        const fenetre = window.open('', '_blank', 'width=1100,height=800');
        if(!fenetre){
            Swal.fire({icon:'error', title:'Impression bloquée', text:'Autorisez les fenêtres contextuelles pour imprimer cet état.'});
            return;
        }

        const contenuImpression = `
            <!doctype html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>État des adhérents par police</title>
                <style>
                    @page { size: A4 portrait; margin: 14mm 12mm 18mm; }
                    * { box-sizing: border-box; }
                    body { margin: 0; color: #243247; font: 10pt/1.4 Arial, Helvetica, sans-serif; }
                    .report-header { display: flex; align-items: center; gap: 20px; padding: 0 0 14px; border-bottom: 3px solid #17365d; }
                    .logo { display: block; width: 145px; max-height: 58px; object-fit: contain; }
                    .heading { flex: 1; text-align: right; }
                    .heading h1 { margin: 0; color: #17365d; font-size: 19pt; letter-spacing: .3px; }
                    .heading p { margin: 4px 0 0; color: #66758a; font-size: 9pt; }
                    .summary { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 20px; margin: 16px 0; padding: 12px 14px; border: 1px solid #d5deea; border-left: 4px solid #17365d; background: #f5f8fc; }
                    .summary .policies { grid-column: 1 / -1; overflow-wrap: anywhere; }
                    .summary strong { color: #17365d; }
                    table { width: 100%; border-collapse: collapse; table-layout: fixed; }
                    thead { display: table-header-group; }
                    th, td { padding: 7px 6px; border: 1px solid #cbd4df; text-align: left; overflow-wrap: anywhere; }
                    thead th { background: #17365d; color: #fff; font-size: 9pt; }
                    tbody tr:nth-child(even):not(.group-heading) { background: #f7f9fc; }
                    .group-heading th { padding: 8px; border-color: #aab9cc; background: #e8eef6; color: #17365d; break-after: avoid; }
                    .group-heading span { font-weight: normal; color: #52647a; }
                    th:nth-child(1) { width: 25%; }
                    th:nth-child(2) { width: 35%; }
                    th:nth-child(3) { width: 20%; }
                    th:nth-child(4) { width: 20%; text-align: right; }
                    .amount { text-align: right; }
                    .name { font-weight: 600; }
                    tbody tr { break-inside: avoid; }
                    .signatures { display: flex; justify-content: space-between; gap: 30px; margin-top: 34px; }
                    .signature { width: 42%; min-height: 65px; padding-top: 8px; border-top: 1px solid #8794a5; text-align: center; color: #52647a; }
                    .footer { margin-top: 18px; padding-top: 8px; border-top: 1px solid #d5deea; color: #748196; font-size: 8pt; text-align: center; }
                    @media print {
                        body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
                    }
                </style>
            </head>
            <body>
                <header class="report-header">
                    <img class="logo" src="{{ asset('thm/img/logoweb.png') }}" alt="Logo SOGEMAD" onerror="this.style.display='none'">
                    <div class="heading">
                        <h1>ÉTAT DES ADHÉRENTS</h1>
                        <p>Liste des adhérents principaux par police</p>
                    </div>
                </header>
                <section class="summary">
                    <div><strong>Date d’édition :</strong> ${echapperHtml(dateImpression)}</div>
                    <div><strong>Total :</strong> ${numero} adhérent${numero > 1 ? 's' : ''}</div>
                    <div class="policies"><strong>Police(s) sélectionnée(s) :</strong> ${echapperHtml(policesLabels.join(', '))}</div>
                </section>
                <table>
                    <thead><tr>
                        <th>Matricule</th><th>Nom</th><th>Téléphone</th><th>Prime</th>
                    </tr></thead>
                    <tbody>${contenuAdherents}</tbody>
                </table>
                <section class="signatures">
                    <div class="signature">Visa / Signature</div>
                    <div class="signature">Cachet</div>
                </section>
                <footer class="footer">Document généré le ${echapperHtml(dateImpression)} — SOGEMAD</footer>
            </body>
            </html>
        `;

        fenetre.addEventListener('load', function(){
            fenetre.focus();
            fenetre.print();
        }, {once: true});
        fenetre.document.open();
        fenetre.document.write(contenuImpression);
        fenetre.document.close();
    }
</script>
