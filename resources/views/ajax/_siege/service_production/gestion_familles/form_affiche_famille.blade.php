@php
    use App\Models\All_model;
    $all_model = new All_model();

    if((session()->get('userdata')['user_profil'] == '4')||(session()->get('userdata')['user_profil'] == '5')||(session()->get('userdata')['user_profil'] == '8')||(session()->get('userdata')['user_profil'] == '9'))
    {
        $champs_desactive = 'disabled';
    }else
    {
        $champs_desactive = '';
    }
@endphp
<style>
    /* Vue-like login look */
    .modern-card {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef5ff 40%, #ffffff 100%);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(2, 8, 23, 0.08), 0 2px 8px rgba(2, 8, 23, 0.04);
        padding: 24px 20px 20px 20px;
        margin-bottom: 28px;
        border: 1px solid #e2e8f0;
    }
    .modern-badge {
        background: #3b82f6;
        color: #fff;
        border-radius: 999px;
        font-size: 11pt;
        padding: 6px 12px;
        margin-right: 6px;
        font-weight: 600;
        box-shadow: 0 6px 14px rgba(59, 130, 246, 0.18);
    }
    .modern-btn {
        border-radius: 999px;
        font-weight: 600;
        font-size: 11pt;
        padding: 8px 18px;
        margin: 2px 4px;
        box-shadow: 0 8px 18px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .modern-btn-success {
        background: linear-gradient(135deg, #22c55e 0%, #86efac 100%);
        color: #0f172a;
        border: none;
    }
    .modern-btn-info {
        background: linear-gradient(135deg, #3b82f6 0%, #93c5fd 100%);
        color: #0f172a;
        border: none;
    }
    .modern-btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #fca5a5 100%);
        color: #0f172a;
        border: none;
    }
    .modern-btn-success:hover, .modern-btn-info:hover, .modern-btn-danger:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 24px rgba(2, 8, 23, 0.18);
        color: #fff;
    }
    .modern-section-title {
        font-size: 18pt;
        font-weight: 700;
        color: #fff;
        margin-bottom: 18px;
    }
    .modern-tab-content {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 8px 22px rgba(2, 8, 23, 0.06);
        background: #ffffff;
        margin-bottom: 24px;
        padding: 18px 12px 12px 12px;
    }
    .modern-tab-nav .nav-link.active {
        background: #4560a1;
        color: #fff !important;
        font-weight: 700;
        border-radius: 12px 12px 0 0;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
    }
    .modern-tab-nav .nav-link {
        color: #4560a1;
        font-weight: 600;
        font-size: 12.5pt;
        border-radius: 12px 12px 0 0;
        margin-right: 4px;
        background: #f1f5f9;
        transition: background 0.2s, color 0.2s;
    }
    .modern-tab-nav .nav-link:not(.active):hover {
        background: #e2e8f0;
        color: #fff;
    }
    .modern-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #0f172a;
    }
    .modern-panel {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(2, 8, 23, 0.06);
        background: #ffffff;
        width: 100%;
        padding-top: 6px;
        padding-bottom: 6px;
    }
    .modern-panel-danger {
        border: 1px solid #fecaca;
        background: #fff1f2;
        box-shadow: 0 10px 24px rgba(239, 68, 68, 0.12);
        border-radius: 14px;
        width: 100%;
        padding-top: 6px;
        padding-bottom: 6px;
    }
    .modern-actions {
        background: #f8fafc;
        border: 1px dashed #e2e8f0;
        border-radius: 14px;
        width: 100%;
        padding: 10px 0;
    }
    .modern-photo {
        width: 180px;
        height: 210px;
        /*object-fit: cover;*/
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 22px rgba(2, 8, 23, 0.12);
        cursor: pointer;
    }
    .modern-soft-badge {
        background: #eff6ff;
        color: #1e3a8a;
        border-radius: 10px;
        font-weight: 700;
    }

    #div_famille_existante {
        --famille-ink: #17324d;
        --famille-muted: #64748b;
        --famille-line: #dce6f0;
        --famille-primary: #3156a3;
        --famille-surface: #ffffff;
        color: var(--famille-ink);
        padding: clamp(12px, 2vw, 24px);
        border: 1px solid var(--famille-line);
        border-radius: 20px;
        background:
            radial-gradient(ellipse at top left, rgba(219, 234, 254, 0.6), transparent 42%),
            #f5f8fc;
        box-shadow: 0 16px 42px rgba(23, 50, 77, 0.09);
    }

    #div_famille_existante > .col-xl-12 {
        min-width: 0;
    }

    #div_famille_existante .modern-tab-nav {
        gap: 8px;
        padding: 8px;
        margin-bottom: 16px !important;
        border: 1px solid var(--famille-line);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.88);
        box-shadow: 0 5px 16px rgba(23, 50, 77, 0.05);
    }

    #div_famille_existante .modern-tab-nav .nav-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 46px;
        padding: 10px 14px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: transparent;
        color: #52657b;
        font-size: 0.95rem;
        line-height: 1.3;
        transition: background-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
    }

    #div_famille_existante .modern-tab-nav .nav-link:not(.active):hover {
        background: #edf3fb;
        color: var(--famille-primary);
    }

    #div_famille_existante .modern-tab-nav .nav-link.active {
        border-color: rgba(49, 86, 163, 0.16);
        background: linear-gradient(135deg, #3156a3, #4777c8);
        color: #ffffff !important;
        box-shadow: 0 6px 14px rgba(49, 86, 163, 0.22);
    }

    #div_famille_existante .modern-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        min-height: 24px;
        margin: 0 0 0 3px;
        padding: 3px 7px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-size: 0.78rem;
        box-shadow: none;
    }

    #div_famille_existante .modern-tab-content {
        padding: clamp(10px, 1.8vw, 20px);
        border-color: var(--famille-line);
        border-radius: 16px;
        background: var(--famille-surface);
        box-shadow: 0 8px 24px rgba(23, 50, 77, 0.055);
    }

    #div_famille_existante .tab-pane > .card-body {
        padding: 0;
    }

    #div_famille_existante .modern-panel,
    #div_famille_existante .modern-panel-danger {
        margin-bottom: 14px;
        padding: 14px;
        border-color: var(--famille-line);
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 5px 16px rgba(23, 50, 77, 0.045);
    }

    #div_famille_existante .modern-panel-danger {
        border-color: #f3d9dc;
        background: linear-gradient(120deg, #fff8f8, #ffffff);
    }

    #div_famille_existante .prime-base-display {
        margin: 0 0 14px;
    }

    #div_famille_existante .prime-base-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        min-height: 76px;
        padding: 14px 18px;
        border: 1px solid #f0d4d5;
        border-left: 5px solid #d71920;
        border-radius: 14px;
        background: linear-gradient(115deg, #fff4f4 0%, #ffffff 62%, #fafafa 100%);
        box-shadow: 0 7px 18px rgba(25, 28, 34, 0.06);
    }

    #div_famille_existante .prime-base-card__label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #4a3032;
        font-size: 1rem;
        font-weight: 700;
    }

    #div_famille_existante .prime-base-card__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        border-radius: 11px;
        background: #ffe4e5;
        color: #bd171e;
        font-size: 1.25rem;
    }

    #div_famille_existante .prime-base-card__amount {
        color: #a92e3c;
        font-size: clamp(1.2rem, 2.4vw, 1.65rem);
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        text-align: right;
        white-space: nowrap;
    }

    #div_famille_existante .prime-base-card__currency {
        margin-left: 6px;
        color: #64748b;
        font-size: 0.85rem;
        font-weight: 700;
    }

    #div_famille_existante .family-limits-panel,
    #div_famille_existante .family-premium-panel {
        gap: 2px 0;
        padding: 18px;
        border-color: #e7e8eb;
        background: #fbfbfc;
    }

    #div_famille_existante .family-limits-heading,
    #div_famille_existante .family-premium-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0 0 8px;
        padding: 0 10px 13px;
        border-bottom: 1px solid #ececef;
    }

    #div_famille_existante .family-limits-heading > i,
    #div_famille_existante .family-premium-heading > i {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 11px;
        background: #fff0f0;
        color: #c4161d;
        font-size: 1.15rem;
    }

    #div_famille_existante .family-limits-heading strong,
    #div_famille_existante .family-premium-heading strong {
        display: block;
        color: #292d35;
        font-size: 0.9rem;
        font-weight: 750;
    }

    #div_famille_existante .family-limits-heading small,
    #div_famille_existante .family-premium-heading small {
        display: block;
        margin-top: 2px;
        color: #777d87;
        font-size: 0.73rem;
    }

    #div_famille_existante .family-limit-field,
    #div_famille_existante .family-premium-field {
        padding: 10px;
    }

    #div_famille_existante .family-limit-field > label,
    #div_famille_existante .family-premium-field > label {
        display: block;
        min-height: 2.4em;
        margin-bottom: 7px;
        color: #555b66;
        font-size: 0.76rem !important;
        font-weight: 700;
        line-height: 1.35;
    }

    #div_famille_existante .family-limit-field .form-control,
    #div_famille_existante .family-premium-field .form-control {
        min-height: 46px;
        border-color: #dfe1e5;
        border-radius: 10px;
        background: #ffffff;
        color: #292d35;
        font-size: 1rem !important;
        font-variant-numeric: tabular-nums;
    }

    #div_famille_existante .family-limit-field .form-control:focus,
    #div_famille_existante .family-premium-field .form-control:focus {
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    #div_famille_existante .family-premium-field--total {
        border-left: 1px solid #ececef;
    }

    #div_famille_existante .family-premium-field--total .form-control {
        border-color: #f0c5c7;
        background: #fff5f5;
        color: #b51219;
        font-weight: 800;
    }

    #div_famille_existante .family-form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-top: 2px;
        padding: 16px 18px;
        border: 1px solid #e7e8eb;
        border-radius: 14px;
        background: #f7f7f8;
    }

    #div_famille_existante .family-form-actions-copy strong {
        display: block;
        color: #292d35;
        font-size: 0.88rem;
        font-weight: 750;
    }

    #div_famille_existante .family-form-actions-copy small {
        display: block;
        margin-top: 3px;
        color: #777d87;
        font-size: 0.74rem;
    }

    #div_famille_existante .family-form-actions .modern-actions {
        width: auto;
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
    }

    #div_famille_existante .family-form-actions .modern-actions center {
        justify-content: flex-end;
    }

    #div_famille_existante .family-form-actions .family-save-button {
        border: 1px solid #c4161d;
        background: #d71920;
        color: #ffffff;
        box-shadow: 0 5px 12px rgba(215, 25, 32, 0.16);
    }

    #div_famille_existante .family-form-actions .family-cancel-button {
        border: 1px solid #d8dade;
        background: #ffffff;
        color: #565c66;
        box-shadow: none;
    }

    #div_famille_existante .family-form-actions .family-save-button:hover,
    #div_famille_existante .family-form-actions .family-save-button:focus {
        border-color: #a90f16 !important;
        background: #b51219 !important;
        color: #ffffff !important;
    }

    #div_famille_existante .family-form-actions .family-cancel-button:hover,
    #div_famille_existante .family-form-actions .family-cancel-button:focus {
        border-color: #b51219 !important;
        background: #fff0f0 !important;
        color: #a90f16 !important;
    }

    #div_famille_existante .form-label,
    #div_famille_existante .col-form-label {
        color: #344b63;
    }

    #div_famille_existante .form-control,
    #div_famille_existante .form-select {
        min-height: 42px;
        border-color: #cfdae6;
        border-radius: 9px;
        background-color: #ffffff;
        color: var(--famille-ink);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    #div_famille_existante .form-control:focus,
    #div_famille_existante .form-select:focus {
        border-color: #6a91d2;
        box-shadow: 0 0 0 3px rgba(71, 119, 200, 0.14);
    }

    #div_famille_existante .form-control:disabled,
    #div_famille_existante .form-select:disabled {
        border-color: #e3e9f0;
        background-color: #f3f6f9;
        color: var(--famille-muted);
        opacity: 1;
    }

    #div_famille_existante .badge.bg-label-primary {
        display: inline-flex;
        align-items: center;
        min-height: 34px;
        padding: 7px 10px;
        overflow-wrap: anywhere;
        border: 1px solid #dce7f6;
        border-radius: 9px;
        background: #f1f6fd !important;
        color: #2d4d7b !important;
        text-align: left;
    }

    #div_famille_existante .modern-actions {
        margin-top: 8px;
        padding: 14px;
        border: 1px solid var(--famille-line);
        border-radius: 14px;
        background: #f7f9fc;
    }

    #div_famille_existante .modern-actions center {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
    }

    #div_famille_existante .modern-actions br {
        display: none;
    }

    #div_famille_existante .btn {
        min-height: 40px;
        border-radius: 999px;
        font-weight: 600;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    #div_famille_existante .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(23, 50, 77, 0.14);
    }

    #div_famille_existante .espace_photo_beneficiaire > [class*="col-"] > .modern-panel {
        height: 100%;
        padding: 12px !important;
        border-color: var(--famille-line);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    #div_famille_existante .espace_photo_beneficiaire > [class*="col-"] > .modern-panel:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(23, 50, 77, 0.11);
    }

    #div_famille_existante .modern-photo {
        max-width: 100%;
        object-fit: cover;
        border: 3px solid #ffffff;
        outline: 1px solid var(--famille-line);
        box-shadow: 0 8px 20px rgba(23, 50, 77, 0.14);
        transition: transform 0.18s ease;
    }

    #div_famille_existante .modern-photo:hover {
        transform: scale(1.02);
    }

    #div_famille_existante :focus-visible {
        outline: 3px solid rgba(71, 119, 200, 0.55);
        outline-offset: 2px;
    }

    @media (max-width: 767.98px) {
        #div_famille_existante {
            padding: 10px;
            border-radius: 14px;
        }

        #div_famille_existante .modern-tab-nav {
            display: flex;
            flex-wrap: nowrap;
            justify-content: flex-start;
            overflow-x: auto;
            overscroll-behavior-x: contain;
            scrollbar-width: thin;
        }

        #div_famille_existante .modern-tab-nav .nav-link {
            flex: 0 0 auto;
            min-height: 42px;
            font-size: 0.88rem;
        }

        #div_famille_existante .modern-tab-content {
            padding: 10px;
        }

        #div_famille_existante .modern-panel,
        #div_famille_existante .modern-panel-danger {
            padding: 10px;
        }

        #div_famille_existante .prime-base-card {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
            padding: 12px 14px;
        }

        #div_famille_existante .prime-base-card__amount {
            padding-left: 48px;
            text-align: left;
        }

        #div_famille_existante .modern-photo {
            width: min(100%, 180px);
            height: 210px;
        }

        #div_famille_existante .modern-actions .btn {
            width: 100%;
            max-width: 360px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #div_famille_existante *,
        #div_famille_existante *::before,
        #div_famille_existante *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }

    #div_famille_existante {
        --famille-ink: #20232a;
        --famille-muted: #767d88;
        --famille-line: #e7e8eb;
        --famille-primary: #d71920;
        display: block;
        margin: 0;
        padding: clamp(12px, 2vw, 22px);
        border: 0;
        border-radius: 24px;
        background:
            radial-gradient(ellipse at 100% 0%, rgba(215, 25, 32, 0.055), transparent 34%),
            #f3f4f6;
        box-shadow: none;
    }

    #div_famille_existante > .col-xl-12 {
        display: grid;
        grid-template-areas:
            "sidebar heading"
            "sidebar content";
        grid-template-columns: minmax(210px, 248px) minmax(0, 1fr);
        gap: 16px 20px;
        padding: 0;
    }

    #div_famille_existante .family-profile-sidebar {
        position: sticky;
        top: 12px;
        grid-area: sidebar;
        display: flex;
        min-width: 0;
        min-height: 560px;
        flex-direction: column;
        padding: 22px 15px 16px;
        border: 1px solid #292c33;
        border-radius: 20px;
        background: linear-gradient(165deg, #24272e, #15171c 70%);
        color: #fff;
        box-shadow: 0 16px 34px rgba(17, 19, 24, 0.17);
    }

    #div_famille_existante .family-profile-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 0 5px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.11);
    }

    #div_famille_existante .family-profile-brand-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 13px;
        background: #d71920;
        color: #fff;
        font-size: 1.25rem;
    }

    #div_famille_existante .family-profile-brand-copy {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 3px;
    }

    #div_famille_existante .family-profile-brand-copy > span,
    #div_famille_existante .family-profile-nav-caption,
    #div_famille_existante .family-profile-sidebar-footer > span {
        color: #a9adb5;
        font-size: 0.63rem;
        font-weight: 750;
        letter-spacing: 0.12em;
    }

    #div_famille_existante .family-profile-brand-copy > strong {
        color: #fff;
        font-size: 0.9rem;
        letter-spacing: 0.03em;
    }

    #div_famille_existante .family-profile-nav-caption {
        margin: 23px 10px 9px;
        color: #777d87;
    }

    #div_famille_existante .modern-tab-nav {
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 0;
        margin: 0 !important;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    #div_famille_existante .modern-tab-nav .nav-link {
        display: flex;
        width: 100%;
        min-height: 47px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: flex-start;
        gap: 9px;
        padding: 10px 11px;
        border: 1px solid transparent;
        border-left: 3px solid transparent;
        border-radius: 10px;
        background: transparent;
        color: #b7bbc3 !important;
        font-size: 0.84rem;
        text-align: left;
        box-shadow: none;
    }

    #div_famille_existante .modern-tab-nav .nav-link > i {
        width: 18px;
        margin: 0 !important;
        color: #9298a2;
        font-size: 1.05rem;
    }

    #div_famille_existante .modern-tab-nav .nav-link strong {
        font-weight: 600;
    }

    #div_famille_existante .modern-tab-nav .nav-link:not(.active):hover {
        border-color: rgba(255, 255, 255, 0.07);
        border-left-color: rgba(215, 25, 32, 0.7);
        background: rgba(255, 255, 255, 0.055);
        color: #fff !important;
    }

    #div_famille_existante .modern-tab-nav .nav-link.active {
        border-color: rgba(255, 255, 255, 0.08);
        border-left-color: #ef343a;
        background: rgba(255, 255, 255, 0.095);
        color: #fff !important;
        box-shadow: none;
    }

    #div_famille_existante .modern-tab-nav .nav-link.active > i {
        color: #ff5b60;
    }

    #div_famille_existante .modern-badge {
        min-width: 25px;
        min-height: 23px;
        margin-left: auto;
        padding: 3px 7px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 7px;
        background: rgba(215, 25, 32, 0.2) !important;
        color: #ff9a9d !important;
        font-size: 0.7rem;
    }

    #div_famille_existante .family-profile-sidebar-footer {
        display: flex;
        flex-direction: column;
        gap: 5px;
        margin-top: auto;
        padding: 15px 9px 2px;
        border-top: 1px solid rgba(255, 255, 255, 0.11);
    }

    #div_famille_existante .family-profile-sidebar-footer > strong {
        color: #fff;
        font-size: 1.15rem;
        font-variant-numeric: tabular-nums;
    }

    #div_famille_existante .family-profile-heading {
        grid-area: heading;
        display: flex;
        min-width: 0;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 5px 5px 0;
    }

    #div_famille_existante .family-profile-heading-copy {
        min-width: 0;
    }

    #div_famille_existante .family-profile-eyebrow {
        color: #8c929c;
        font-size: 0.68rem;
        font-weight: 750;
        letter-spacing: 0.13em;
    }

    #div_famille_existante .family-profile-heading h2 {
        margin: 5px 0 3px;
        color: #20232a;
        font-size: clamp(1.3rem, 2vw, 1.8rem);
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    #div_famille_existante .family-profile-heading p {
        margin: 0;
        color: #767d88;
        font-size: 0.86rem;
    }

    #div_famille_existante .family-profile-reference {
        display: flex;
        min-width: 142px;
        flex-direction: column;
        gap: 4px;
        padding: 11px 14px;
        border: 1px solid #f0d7d8;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 5px 14px rgba(34, 37, 43, 0.045);
    }

    #div_famille_existante .family-profile-reference > span {
        color: #8b9099;
        font-size: 0.6rem;
        font-weight: 750;
        letter-spacing: 0.1em;
    }

    #div_famille_existante .family-profile-reference > strong {
        color: #c51c23;
        font-size: 1rem;
        font-variant-numeric: tabular-nums;
    }

    #div_famille_existante .modern-tab-content {
        grid-area: content;
        min-width: 0;
        margin: 0;
        padding: clamp(14px, 2vw, 22px);
        border: 1px solid #e8e9ec;
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(25, 28, 34, 0.055);
    }

    #div_famille_existante .modern-panel.family-identity-panel {
        display: grid;
        grid-template-columns: 220px minmax(0, 1fr);
        overflow: hidden;
        padding: 0;
        border: 0;
        border-radius: 18px;
        background: #1c1f25;
        box-shadow: 0 16px 34px rgba(20, 22, 27, 0.14);
    }

    #div_famille_existante .family-identity-panel > .col-md-9 {
        grid-column: 2;
        width: auto;
        max-width: none;
        padding: clamp(18px, 2.4vw, 30px);
    }

    #div_famille_existante .family-identity-summary {
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }

    #div_famille_existante .family-identity-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: #ff8e92;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.13em;
    }

    #div_famille_existante .family-identity-summary h3 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.35rem, 2.2vw, 1.9rem);
        font-weight: 750;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    #div_famille_existante .family-identity-reference {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
    }

    #div_famille_existante .family-identity-reference > span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 7px;
        background: rgba(255, 255, 255, 0.06);
        color: #aeb3bd;
        font-size: 0.63rem;
        font-weight: 700;
        letter-spacing: 0.06em;
    }

    #div_famille_existante .family-identity-reference strong {
        color: #fff;
        font-size: 0.73rem;
        font-variant-numeric: tabular-nums;
        letter-spacing: 0;
    }

    #div_famille_existante .family-identity-facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 9px;
        padding: 18px 0;
    }

    #div_famille_existante .family-identity-fact {
        display: flex;
        min-width: 0;
        min-height: 64px;
        flex-direction: column;
        justify-content: center;
        gap: 5px;
        padding: 10px 12px;
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.045);
    }

    #div_famille_existante .family-identity-fact > span {
        color: #989eaa;
        font-size: 0.66rem;
        font-weight: 650;
    }

    #div_famille_existante .family-identity-fact > strong {
        color: #f5f6f7;
        font-size: 0.84rem;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    #div_famille_existante .family-identity-statuses {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
    }

    #div_famille_existante .family-identity-status {
        display: flex;
        min-width: 150px;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 11px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.05);
    }

    #div_famille_existante .family-identity-status > span {
        color: #c4c8ce;
        font-size: 0.72rem;
        font-weight: 650;
    }

    #div_famille_existante .family-identity-status .switch {
        margin: 0;
    }

    #div_famille_existante .family-identity-status .switch-label {
        color: #d8dbe0;
        font-size: 0.7rem;
    }

    #div_famille_existante .family-identity-panel > .family-identity-photo {
        grid-column: 1;
        grid-row: 1;
        display: flex;
        width: auto;
        max-width: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 22px 14px;
        border-right: 1px solid rgba(255, 255, 255, 0.1);
        background: linear-gradient(160deg, #292c33, #191b20);
        text-align: center;
    }

    #div_famille_existante .family-identity-photo-label {
        color: #9da2ac;
        font-size: 0.62rem;
        font-weight: 750;
        letter-spacing: 0.11em;
    }

    #div_famille_existante .family-identity-panel .modern-photo {
        width: 154px;
        height: 154px;
        margin: 0 !important;
        border: 5px solid rgba(255, 255, 255, 0.14);
        border-radius: 50%;
        outline: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 14px 30px rgba(0, 0, 0, 0.28);
    }

    #div_famille_existante .family-content-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 24px 2px 10px;
    }

    #div_famille_existante .family-content-section-heading > span {
        display: grid;
        width: 35px;
        height: 35px;
        flex: 0 0 35px;
        place-items: center;
        border-radius: 11px;
        background: #d71920;
        color: #fff;
        font-size: 0.72rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    #div_famille_existante .family-content-section-heading small {
        color: #9a3035;
        font-size: 0.61rem;
        font-weight: 800;
        letter-spacing: 0.13em;
    }

    #div_famille_existante .family-content-section-heading h3 {
        margin: 2px 0 0;
        color: #252830;
        font-size: 0.98rem;
        font-weight: 750;
    }

    #div_famille_existante .family-beneficiary-grid {
        align-items: stretch;
        padding: 18px !important;
        border-color: #e7e8eb;
        background: #fbfbfc;
    }

    #div_famille_existante .family-beneficiary-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
        padding: 0 10px 14px;
        border-bottom: 1px solid #ececef;
    }

    #div_famille_existante .family-beneficiary-heading strong {
        display: block;
        color: #292d35;
        font-size: 1rem;
        font-weight: 750;
    }

    #div_famille_existante .family-beneficiary-heading small {
        display: block;
        margin-top: 3px;
        color: #777d87;
        font-size: 0.76rem;
    }

    #div_famille_existante .family-beneficiary-count {
        display: inline-flex;
        min-width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border: 1px solid #f0c5c7;
        border-radius: 12px;
        background: #fff0f0;
        color: #b51219;
        font-size: 0.9rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    #div_famille_existante .family-beneficiary-card {
        height: 100%;
        overflow: hidden;
        border: 1px solid #e7e8eb;
        border-radius: 15px;
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(25, 28, 34, 0.04);
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    #div_famille_existante .family-beneficiary-card:hover {
        transform: translateY(-3px);
        border-color: #e4a5a8;
        box-shadow: 0 12px 24px rgba(25, 28, 34, 0.1);
    }

    #div_famille_existante .family-beneficiary-card__top {
        display: flex;
        min-height: 46px;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 9px 12px;
        border-bottom: 1px solid #f0f0f2;
        background: #fafafb;
    }

    #div_famille_existante .family-beneficiary-card__index {
        color: #777d87;
        font-size: 0.67rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    #div_famille_existante .family-beneficiary-status-list {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 5px;
    }

    #div_famille_existante .family-beneficiary-status {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 0.66rem;
        font-weight: 700;
        line-height: 1.2;
    }

    #div_famille_existante .family-beneficiary-status--active {
        border: 1px solid #ccebd8;
        background: #effaf3;
        color: #167443;
    }

    #div_famille_existante .family-beneficiary-status--inactive {
        border: 1px solid #f1d0d1;
        background: #fff2f2;
        color: #a9232a;
    }

    #div_famille_existante .family-beneficiary-card__body {
        display: flex;
        min-height: 230px;
        flex-direction: column;
        align-items: center;
        padding: 17px 14px 14px;
        text-align: center;
    }

    #div_famille_existante .family-beneficiary-photo-button {
        display: block;
        width: 110px;
        height: 110px;
        padding: 0;
        overflow: hidden;
        border: 4px solid #ffffff;
        border-radius: 50%;
        background: #f0f1f3;
        box-shadow: 0 0 0 1px #e7e8eb, 0 7px 16px rgba(25, 28, 34, 0.1);
        cursor: pointer;
    }

    #div_famille_existante .family-beneficiary-photo-button .modern-photo {
        display: block;
        width: 100%;
        height: 100%;
        margin: 0 !important;
        border: 0;
        border-radius: inherit;
        object-fit: cover;
        box-shadow: none;
    }

    #div_famille_existante .family-beneficiary-name {
        margin: 13px 0 5px;
        color: #292d35;
        font-size: 0.96rem;
        font-weight: 750;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    #div_famille_existante .family-beneficiary-number {
        color: #777d87;
        font-size: 0.73rem;
        font-weight: 650;
        font-variant-numeric: tabular-nums;
    }

    #div_famille_existante .family-beneficiary-open {
        display: inline-flex;
        min-height: 34px;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: auto;
        padding: 7px 12px;
        border: 1px solid #f0c5c7;
        border-radius: 9px;
        background: #fff6f6;
        color: #a9232a;
        font-size: 0.74rem;
        font-weight: 700;
        text-decoration: none;
    }

    #div_famille_existante .family-beneficiary-open:hover,
    #div_famille_existante .family-beneficiary-open:focus {
        border-color: #d71920;
        background: #d71920;
        color: #ffffff !important;
    }

    #div_famille_existante .family-lost-cards-panel {
        padding: 18px !important;
        border-color: #e7e8eb;
        background: #f6f7f8;
    }

    #div_famille_existante .family-lost-cards-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 12px;
        padding: 16px 18px;
        border-radius: 14px;
        background: #20232a;
        color: #ffffff;
    }

    #div_famille_existante .family-lost-cards-heading-main {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 12px;
    }

    #div_famille_existante .family-lost-cards-heading-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 12px;
        background: #d71920;
        color: #ffffff;
        font-size: 1.2rem;
    }

    #div_famille_existante .family-lost-cards-heading strong {
        display: block;
        color: #ffffff;
        font-size: 0.96rem;
        font-weight: 800;
    }

    #div_famille_existante .family-lost-cards-heading small {
        display: block;
        margin-top: 3px;
        color: #c4c6cb;
        font-size: 0.74rem;
    }

    #div_famille_existante .family-lost-cards-count {
        display: inline-flex;
        min-width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 11px;
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    #div_famille_existante .family-lost-cards-notice {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-bottom: 14px;
        padding: 11px 13px;
        border: 1px solid #f1dfb8;
        border-radius: 11px;
        background: #fffaf0;
        color: #715318;
        font-size: 0.76rem;
        line-height: 1.45;
    }

    #div_famille_existante .family-lost-cards-notice i {
        flex: 0 0 auto;
        margin-top: 1px;
        color: #bd8312;
        font-size: 1rem;
    }

    #div_famille_existante .family-lost-card {
        position: relative;
        display: grid;
        height: 100%;
        grid-template-columns: 78px minmax(0, 1fr);
        align-items: center;
        gap: 13px;
        padding: 14px;
        border: 1px solid #e6e7ea;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(25, 28, 34, 0.04);
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    #div_famille_existante .family-lost-card__index {
        position: absolute;
        top: 8px;
        left: 8px;
        z-index: 1;
        display: inline-flex;
        width: 22px;
        height: 22px;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
        border-radius: 50%;
        background: #b51219;
        color: #ffffff;
        font-size: 0.64rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    #div_famille_existante .family-lost-card:hover {
        transform: translateY(-2px);
        border-color: #e4a5a8;
        box-shadow: 0 10px 22px rgba(25, 28, 34, 0.09);
    }

    #div_famille_existante .family-lost-card__photo {
        width: 78px;
        height: 78px;
        margin: 0 !important;
        border: 3px solid #ffffff;
        border-radius: 13px;
        outline: 1px solid #e7e8eb;
        object-fit: cover;
        box-shadow: none;
        cursor: pointer;
    }

    #div_famille_existante .family-lost-card__details {
        min-width: 0;
    }

    #div_famille_existante .family-lost-card__name {
        display: block;
        margin-bottom: 4px;
        color: #292d35;
        font-size: 0.86rem;
        font-weight: 750;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    #div_famille_existante .family-lost-card__number {
        display: block;
        margin-bottom: 8px;
        color: #777d87;
        font-size: 0.7rem;
        font-weight: 650;
        font-variant-numeric: tabular-nums;
    }

    #div_famille_existante .family-lost-card__status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 9px;
        padding: 5px 8px;
        border: 1px solid #ccebd8;
        border-radius: 999px;
        background: #effaf3;
        color: #167443;
        font-size: 0.66rem;
        font-weight: 750;
    }

    #div_famille_existante .family-lost-card__status--lost {
        border-color: #f1d0d1;
        background: #fff2f2;
        color: #a9232a;
    }

    #div_famille_existante .family-lost-card__action {
        display: flex;
        width: 100%;
        min-height: 34px;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid #f0c5c7;
        border-radius: 9px;
        background: #fff6f6;
        color: #a9232a;
        font-size: 0.7rem;
        font-weight: 750;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    #div_famille_existante .family-lost-card__action:hover,
    #div_famille_existante .family-lost-card__action:focus {
        border-color: #b51219;
        background: #b51219;
        color: #ffffff;
    }

    #div_famille_existante .family-termination-panel {
        display: flex;
        flex-direction: column;
        gap: 16px;
        padding: 18px !important;
        border: 1px solid #e7e8eb;
        border-radius: 16px;
        background: #f6f7f8;
    }

    #div_famille_existante .family-termination-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 18px;
        border-radius: 14px;
        background: #20232a;
        color: #ffffff;
    }

    #div_famille_existante .family-termination-heading-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 12px;
        background: #d71920;
        color: #ffffff;
        font-size: 1.15rem;
    }

    #div_famille_existante .family-termination-heading strong {
        display: block;
        color: #ffffff;
        font-size: 0.96rem;
        font-weight: 800;
    }

    #div_famille_existante .family-termination-heading small {
        display: block;
        margin-top: 3px;
        color: #c4c6cb;
        font-size: 0.74rem;
    }

    #div_famille_existante .family-termination-overview {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 176px;
        gap: 18px;
        padding: 18px;
        border: 1px solid #e7e8eb;
        border-radius: 14px;
        background: #ffffff;
    }

    #div_famille_existante .family-termination-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        color: #292d35;
        font-size: 0.82rem;
        font-weight: 800;
    }

    #div_famille_existante .family-termination-section-title > i {
        color: #b51219;
        font-size: 1rem;
    }

    #div_famille_existante .family-termination-facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    #div_famille_existante .family-termination-fact {
        display: flex;
        min-width: 0;
        min-height: 58px;
        flex-direction: column;
        justify-content: center;
        gap: 4px;
        padding: 9px 10px;
        border: 1px solid #ececef;
        border-radius: 9px;
        background: #fafafb;
    }

    #div_famille_existante .family-termination-fact > span {
        color: #777d87;
        font-size: 0.65rem;
        font-weight: 650;
    }

    #div_famille_existante .family-termination-fact > strong {
        color: #292d35;
        font-size: 0.74rem;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    #div_famille_existante .family-termination-fact > .family-termination-reference {
        color: #b51219;
        font-variant-numeric: tabular-nums;
    }

    #div_famille_existante .family-termination-photo {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px;
        border-radius: 11px;
        background: #24272e;
        text-align: center;
    }

    #div_famille_existante .family-termination-photo > span {
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 750;
    }

    #div_famille_existante .family-termination-photo .modern-photo {
        width: 112px;
        height: 112px;
        margin: 0 !important;
        border: 4px solid rgba(255, 255, 255, 0.18);
        border-radius: 50%;
        outline: 1px solid rgba(255, 255, 255, 0.25);
        object-fit: cover;
        cursor: pointer;
    }

    #div_famille_existante .family-termination-photo > small {
        color: #c4c6cb;
        font-size: 0.62rem;
    }

    #div_famille_existante .family-termination-fields-title {
        margin: 2px 2px -5px;
    }

    #div_famille_existante .family-termination-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    #div_famille_existante .family-termination-field-card {
        min-width: 0;
        padding: 16px;
        border: 1px solid #e7e8eb;
        border-top: 3px solid #c58a1b;
        border-radius: 13px;
        background: #ffffff;
    }

    #div_famille_existante .family-termination-field-card--retrait {
        border-top-color: #b51219;
    }

    #div_famille_existante .family-termination-field-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    #div_famille_existante .family-termination-field-heading > span {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        place-items: center;
        border-radius: 10px;
        background: #fff7e6;
        color: #9a6a13;
        font-size: 1rem;
    }

    #div_famille_existante .family-termination-field-card--retrait .family-termination-field-heading > span {
        background: #fff0f0;
        color: #b51219;
    }

    #div_famille_existante .family-termination-field-heading strong {
        display: block;
        color: #292d35;
        font-size: 0.82rem;
        font-weight: 800;
    }

    #div_famille_existante .family-termination-field-heading small {
        display: block;
        margin-top: 2px;
        color: #777d87;
        font-size: 0.66rem;
    }

    #div_famille_existante .family-termination-field {
        margin-top: 11px;
    }

    #div_famille_existante .family-termination-field .form-label {
        margin-bottom: 5px;
        color: #555b65;
        font-size: 0.72rem;
        font-weight: 700;
    }

    #div_famille_existante .family-termination-field .form-control {
        border-color: #dfe1e5;
        border-radius: 9px;
        background: #ffffff;
        color: #292d35;
        font-size: 0.78rem;
        font-weight: 550;
    }

    #div_famille_existante .family-termination-field textarea.form-control {
        min-height: 82px;
        resize: vertical;
    }

    #div_famille_existante .family-termination-field .form-control:focus {
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    #div_famille_existante .family-termination-confirm {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border: 1px solid #f1dfb8;
        border-radius: 12px;
        background: #fffaf0;
    }

    #div_famille_existante .family-termination-confirm-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 11px;
        background: #fff0cf;
        color: #a87310;
        font-size: 1.05rem;
    }

    #div_famille_existante .family-termination-confirm-copy {
        min-width: 0;
        flex: 1 1 auto;
    }

    #div_famille_existante .family-termination-confirm-copy strong {
        display: block;
        color: #4a3b1b;
        font-size: 0.77rem;
        font-weight: 800;
    }

    #div_famille_existante .family-termination-confirm-copy small {
        display: block;
        margin-top: 3px;
        color: #715318;
        font-size: 0.69rem;
        line-height: 1.4;
    }

    #div_famille_existante .family-termination-confirm .switch {
        flex: 0 0 auto;
        margin: 0;
    }

    #div_famille_existante .family-termination-confirm .switch-label {
        color: #555b65;
        font-size: 0.69rem;
        font-weight: 700;
    }

    #div_famille_existante .family-termination-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px 16px;
        border: 1px solid #e7e8eb;
        border-radius: 12px;
        background: #ffffff;
    }

    #div_famille_existante .family-termination-actions-copy strong {
        display: block;
        color: #292d35;
        font-size: 0.78rem;
        font-weight: 800;
    }

    #div_famille_existante .family-termination-actions-copy small {
        display: block;
        margin-top: 3px;
        color: #777d87;
        font-size: 0.68rem;
    }

    #div_famille_existante .family-termination-actions-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 8px;
    }

    #div_famille_existante .family-termination-submit {
        min-height: 40px;
        padding: 9px 14px;
        border: 1px solid #c4161d;
        background: #d71920;
        color: #ffffff;
        font-size: 0.73rem;
        font-weight: 750;
        box-shadow: 0 5px 12px rgba(215, 25, 32, 0.16);
    }

    #div_famille_existante .family-termination-submit:hover,
    #div_famille_existante .family-termination-submit:focus {
        border-color: #a90f16 !important;
        background: #b51219 !important;
        color: #ffffff !important;
    }

    #div_famille_existante .family-termination-cancel {
        min-height: 40px;
        padding: 9px 14px;
        border: 1px solid #d8dade;
        background: #ffffff;
        color: #565c66;
        font-size: 0.73rem;
        font-weight: 700;
    }

    #div_famille_existante .family-termination-cancel:hover,
    #div_famille_existante .family-termination-cancel:focus {
        border-color: #b51219 !important;
        background: #fff0f0 !important;
        color: #a90f16 !important;
    }

    @media (max-width: 991.98px) {
        #div_famille_existante .family-termination-facts {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        #div_famille_existante .family-termination-overview {
            grid-template-columns: minmax(0, 1fr) 150px;
        }
    }

    @media (max-width: 767.98px) {
        #div_famille_existante .family-termination-overview {
            grid-template-columns: minmax(0, 1fr);
        }

        #div_famille_existante .family-termination-photo {
            grid-row: 1;
        }

        #div_famille_existante .family-termination-fields {
            grid-template-columns: minmax(0, 1fr);
        }

        #div_famille_existante .family-termination-actions {
            align-items: stretch;
            flex-direction: column;
        }

        #div_famille_existante .family-termination-actions-buttons {
            justify-content: stretch;
        }

        #div_famille_existante .family-termination-actions-buttons .btn {
            flex: 1 1 100%;
        }
    }

    @media (max-width: 575.98px) {
        #div_famille_existante .family-termination-panel {
            padding: 10px !important;
        }

        #div_famille_existante .family-termination-heading,
        #div_famille_existante .family-termination-overview,
        #div_famille_existante .family-termination-field-card {
            padding: 13px;
        }

        #div_famille_existante .family-termination-facts {
            grid-template-columns: minmax(0, 1fr);
        }

        #div_famille_existante .family-termination-confirm {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        #div_famille_existante .family-termination-confirm .switch {
            margin-left: 49px;
        }
    }

    #div_famille_existante .family-beneficiary-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 14px;
        padding: 14px 16px;
        border: 1px solid #e7e8eb;
        border-radius: 14px;
        background: #f7f7f8;
    }

    #div_famille_existante .family-beneficiary-actions-copy strong {
        display: block;
        color: #292d35;
        font-size: 0.86rem;
        font-weight: 750;
    }

    #div_famille_existante .family-beneficiary-actions-copy small {
        display: block;
        margin-top: 3px;
        color: #777d87;
        font-size: 0.73rem;
    }

    #div_famille_existante .family-beneficiary-actions .modern-actions {
        width: auto;
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
    }

    #div_famille_existante .family-beneficiary-actions .family-add-beneficiary-button {
        border: 1px solid #c4161d;
        background: #d71920;
        color: #ffffff;
        box-shadow: 0 5px 12px rgba(215, 25, 32, 0.14);
    }

    #div_famille_existante .family-beneficiary-actions .family-cancel-button {
        border: 1px solid #d8dade;
        background: #ffffff;
        color: #565c66;
        box-shadow: none;
    }

    #div_famille_existante .family-beneficiary-actions .family-cancel-button:hover,
    #div_famille_existante .family-beneficiary-actions .family-cancel-button:focus {
        border-color: #b51219 !important;
        background: #fff0f0 !important;
        color: #a90f16 !important;
    }

    #div_famille_existante .family-contract-panel > [class*="col-"] {
        padding: 11px;
        border: 1px solid #ececef;
        border-radius: 11px;
        background: #fafafb;
    }

    #div_famille_existante .family-contract-panel .form-label {
        margin-bottom: 6px;
        color: #656c77;
        font-size: 0.74rem !important;
        font-weight: 700;
    }

    #div_famille_existante .family-payment-toggle-panel {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        padding: 14px;
        border-color: #f0d4d5;
        background: linear-gradient(135deg, #fff8f8, #ffffff 68%);
    }

    #div_famille_existante .family-payment-toggle-panel > [class*="col-"] {
        display: flex;
        width: auto;
        max-width: none;
        min-height: 82px;
        align-items: center;
        gap: 13px;
        padding: 14px 16px;
        border: 1px solid #e8e9ec;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 3px 10px rgba(25, 28, 34, 0.035);
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    #div_famille_existante .family-payment-toggle-panel > [class*="col-"]:hover {
        transform: translateY(-2px);
        border-color: #d71920;
        box-shadow: 0 8px 18px rgba(215, 25, 32, 0.09);
    }

    #div_famille_existante .family-payment-option-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 12px;
        background: #fff0f0;
        color: #c4161d;
        font-size: 1.25rem;
    }

    #div_famille_existante .family-payment-toggle-panel .switch {
        display: flex;
        min-width: 0;
        flex: 1;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 0;
    }

    #div_famille_existante .family-payment-toggle-panel .switch-label {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 4px;
        color: #292d35;
        font-size: 0.88rem !important;
        line-height: 1.3;
    }

    #div_famille_existante .family-payment-option-description {
        color: #777d87;
        font-size: 0.72rem;
        font-weight: 500;
    }

    #div_famille_existante .family-payment-details-panel {
        padding: 18px;
    }

    #div_famille_existante .family-payment-details-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 8px;
        padding: 0 10px 13px;
        border-bottom: 1px solid #ececef;
    }

    #div_famille_existante .family-payment-details-heading > i {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        place-items: center;
        border-radius: 10px;
        background: #f3f4f6;
        color: #434852;
        font-size: 1.1rem;
    }

    #div_famille_existante .family-payment-details-heading strong {
        display: block;
        color: #292d35;
        font-size: 0.88rem;
        font-weight: 750;
    }

    #div_famille_existante .family-payment-details-heading small {
        display: block;
        margin-top: 2px;
        color: #777d87;
        font-size: 0.73rem;
    }

    #div_famille_existante .family-payment-details-panel > [class*="col-"] {
        padding: 10px;
    }

    #div_famille_existante .family-payment-details-panel .form-label {
        font-size: 0.74rem !important;
    }

    #div_famille_existante .tab-pane > .card-body {
        padding: 0;
    }

    #div_famille_existante .modern-panel,
    #div_famille_existante .modern-panel-danger {
        min-width: 0;
        margin: 0 0 15px;
        padding: 16px;
        border: 1px solid #e9eaed;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(25, 28, 34, 0.035);
    }

    #div_famille_existante .modern-panel-danger {
        border-color: #f0d4d5;
        background: linear-gradient(115deg, #fff7f7, #fff);
        box-shadow: none;
    }

    #div_famille_existante .form-label,
    #div_famille_existante .col-form-label {
        color: #656c77;
    }

    #div_famille_existante .form-control,
    #div_famille_existante .form-select {
        min-height: 42px;
        border-color: #dfe1e5;
        border-radius: 9px;
        background-color: #fff;
        color: #252932;
    }

    #div_famille_existante .form-control:focus,
    #div_famille_existante .form-select:focus {
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    #div_famille_existante .form-control:disabled,
    #div_famille_existante .form-select:disabled {
        border-color: #e7e8eb;
        background-color: #f5f6f7;
        color: #777d87;
        opacity: 1;
    }

    #div_famille_existante .badge.bg-label-primary {
        display: flex;
        width: 100%;
        min-height: 38px;
        align-items: center;
        padding: 7px 10px;
        overflow-wrap: anywhere;
        border: 1px solid #e7e8eb;
        border-radius: 9px;
        background: #f7f7f8 !important;
        color: #292d35 !important;
        font-size: 0.86rem !important;
        text-align: left;
    }

    #div_famille_existante .modern-actions {
        padding: 13px;
        border: 1px solid #e7e8eb;
        border-radius: 13px;
        background: #f7f7f8;
    }

    #div_famille_existante .modern-actions center {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
    }

    #div_famille_existante .modern-actions br {
        display: none;
    }

    #div_famille_existante .btn {
        min-height: 40px;
        border-radius: 10px;
        font-weight: 650;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    #div_famille_existante .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(25, 28, 34, 0.12);
    }

    #div_famille_existante .espace_photo_beneficiaire > [class*="col-"] > .modern-panel {
        height: 100%;
        border-color: #e7e8eb;
    }

    #div_famille_existante .modern-photo {
        max-width: 100%;
        object-fit: cover;
        border: 3px solid #fff;
        outline: 1px solid #e7e8eb;
        box-shadow: 0 8px 20px rgba(25, 28, 34, 0.12);
    }

    #div_famille_existante :focus-visible {
        outline: 3px solid rgba(215, 25, 32, 0.35);
        outline-offset: 2px;
    }

    #modalFicheFamille,
    #div_famille_existante {
        --bs-primary: #d71920;
        --bs-primary-rgb: 215, 25, 32;
        --bs-link-color: #b51219;
        --bs-link-hover-color: #8f1117;
    }

    #div_famille_existante .btn:not(:disabled):not(.disabled):not(.family-cancel-button):hover,
    #div_famille_existante .btn:not(:disabled):not(.disabled):not(.family-cancel-button):focus,
    #div_famille_existante .btn:not(:disabled):not(.disabled):not(.family-cancel-button):active {
        border-color: #b51219 !important;
        background-color: #b51219 !important;
        color: #ffffff !important;
    }

    #div_famille_existante a:not(.btn):hover,
    #div_famille_existante a:not(.btn):focus {
        color: #b51219 !important;
    }

    #div_famille_existante .modern-tab-nav .nav-link:not(.active):hover,
    #div_famille_existante .modern-tab-nav .nav-link:not(.active):focus {
        background: rgba(255, 255, 255, 0.055) !important;
        color: #ffffff !important;
    }

    #modalFicheFamille .select2-container--default .select2-results__option--highlighted,
    #modalFicheFamille .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #d71920 !important;
        color: #ffffff !important;
    }

    #modalFicheFamille .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #fce8e8 !important;
        color: #8f1117 !important;
    }

    #modalFicheFamille .select2-container--default.select2-container--focus .select2-selection--single,
    #modalFicheFamille .select2-container--default.select2-container--focus .select2-selection--multiple,
    #modalFicheFamille .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #d71920 !important;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.12) !important;
    }

    @media (max-width: 991.98px) {
        #div_famille_existante > .col-xl-12 {
            grid-template-columns: minmax(190px, 220px) minmax(0, 1fr);
            gap: 13px;
        }

        #div_famille_existante .family-profile-sidebar {
            padding: 18px 12px;
        }

        #div_famille_existante .family-identity-panel {
            grid-template-columns: 180px minmax(0, 1fr);
        }

        #div_famille_existante .family-identity-panel > .col-md-9 {
            padding: 16px;
        }

        #div_famille_existante .family-identity-facts {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        #div_famille_existante > .col-xl-12 {
            grid-template-areas:
                "sidebar"
                "heading"
                "content";
            grid-template-columns: minmax(0, 1fr);
        }

        #div_famille_existante .family-profile-sidebar {
            position: static;
            min-height: 0;
            padding: 14px;
        }

        #div_famille_existante .family-profile-brand {
            padding-bottom: 12px;
        }

        #div_famille_existante .family-profile-nav-caption,
        #div_famille_existante .family-profile-sidebar-footer {
            display: none;
        }

        #div_famille_existante .modern-tab-nav {
            flex-direction: row;
            overflow-x: auto;
            margin-top: 12px !important;
            scrollbar-width: thin;
        }

        #div_famille_existante .modern-tab-nav .nav-link {
            width: max-content;
            min-width: max-content;
            min-height: 42px;
            padding: 8px 10px;
            border: 1px solid transparent;
            border-bottom: 2px solid transparent;
            border-radius: 8px;
        }

        #div_famille_existante .modern-tab-nav .nav-link.active {
            border-color: rgba(255, 255, 255, 0.08);
            border-bottom-color: #ef343a;
        }

        #div_famille_existante .family-profile-heading {
            align-items: flex-start;
            padding: 3px 2px;
        }

        #div_famille_existante .modern-tab-content {
            padding: 13px;
        }

        #div_famille_existante .family-identity-panel {
            grid-template-columns: minmax(0, 1fr);
        }

        #div_famille_existante .family-identity-panel > .col-md-9 {
            grid-column: 1;
            grid-row: 2;
        }

        #div_famille_existante .family-identity-panel > .family-identity-photo {
            grid-column: 1;
            grid-row: 1;
            flex-direction: row;
            justify-content: flex-start;
            border-right: 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        #div_famille_existante .family-identity-panel .modern-photo {
            width: 82px;
            height: 82px;
        }

        #div_famille_existante .family-identity-photo-label {
            margin-right: auto;
        }
    }

    @media (max-width: 575.98px) {
        #div_famille_existante {
            padding: 10px;
            border-radius: 16px;
        }

        #div_famille_existante .family-limits-panel,
        #div_famille_existante .family-premium-panel {
            padding: 11px;
        }

        #div_famille_existante .family-premium-field--total {
            border-left: 0;
        }

        #div_famille_existante .family-form-actions {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding: 14px;
        }

        #div_famille_existante .family-form-actions-copy {
            text-align: center;
        }

        #div_famille_existante .family-form-actions .modern-actions {
            width: 100%;
        }

        #div_famille_existante .family-form-actions .modern-actions center {
            justify-content: center;
        }

        #div_famille_existante .family-profile-heading {
            flex-direction: column;
            gap: 12px;
        }

        #div_famille_existante .family-profile-reference {
            width: 100%;
            min-width: 0;
        }

        #div_famille_existante .modern-tab-content {
            padding: 10px;
        }

        #div_famille_existante .modern-panel,
        #div_famille_existante .modern-panel-danger {
            padding: 11px;
        }

        #div_famille_existante .modern-panel.family-identity-panel {
            padding: 0;
        }

        #div_famille_existante .family-identity-facts {
            grid-template-columns: minmax(0, 1fr);
        }

        #div_famille_existante .family-payment-toggle-panel {
            grid-template-columns: minmax(0, 1fr);
        }

        #div_famille_existante .family-beneficiary-grid {
            padding: 11px !important;
        }

        #div_famille_existante .family-beneficiary-heading {
            align-items: flex-start;
            padding-right: 4px;
            padding-left: 4px;
        }

        #div_famille_existante .family-beneficiary-card__top {
            align-items: flex-start;
            flex-direction: column;
        }

        #div_famille_existante .family-beneficiary-status-list {
            justify-content: flex-start;
        }

        #div_famille_existante .family-beneficiary-actions {
            align-items: stretch;
            flex-direction: column;
            gap: 10px;
            padding: 13px;
        }

        #div_famille_existante .family-beneficiary-actions-copy {
            text-align: center;
        }

        #div_famille_existante .family-beneficiary-actions .modern-actions {
            width: 100%;
        }

        #div_famille_existante .family-identity-status {
            width: 100%;
        }

        #div_famille_existante .modern-actions .btn {
            width: 100%;
            max-width: 360px;
        }
    }

</style>

<div id="div_famille_existante" class="family-profile-shell">
    <div class="col-xl-12">
        <aside class="family-profile-sidebar" aria-label="Navigation du dossier famille">
            <div class="family-profile-brand">
                <span class="family-profile-brand-icon"><i class="ti ti-users"></i></span>
                <span class="family-profile-brand-copy">
                    <span>ESPACE ASSURÉ</span>
                    <strong>GESTION FAMILLE</strong>
                </span>
            </div>
            <div class="family-profile-nav-caption">VOTRE DOSSIER</div>
            <div class="modern-tab-nav nav nav-pills mb-3 nav-fill" role="tablist">
                <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-home" aria-controls="navs-pills-justified-home" aria-selected="true"><i class="tf-icons ti ti-user ti-xs me-1"></i> <strong>Renseignements famille</strong></button>
                <button id="tab_beneficiaires" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#beneficiaires" aria-controls="beneficiaires" aria-selected="false"><i class="tf-icons ti ti-users ti-xs me-1"></i> <strong>Bénéficiaires</strong> <span class="modern-badge bg-danger">{{count($resultat) ?? 0}}</span></button>
                @if($champs_desactive == '')
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#carte_egaree" aria-controls="carte_egaree" aria-selected="false"><i class="tf-icons ti ti-credit-card ti-xs me-1"></i> <strong>Carte égarée</strong></button>
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#resiliation_suspension" aria-controls="resiliation_suspension" aria-selected="false"><i class="tf-icons ti ti-x ti-xs me-1"></i> <strong>Résiliation & suspension</strong></button>
                {{-- <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#famille_confort" aria-controls="famille_confort" aria-selected="false"><i class="tf-icons ti ti-umbrella ti-xs me-1"></i> <strong>Familles Confort</strong></button> --}}
                @endif
            </div>
            <div class="family-profile-sidebar-footer">
                <span>RÉFÉRENCE FAMILLE</span>
                <strong>{{@$resultat[0]->numfam ?? '—'}}</strong>
            </div>
        </aside>
        <header class="family-profile-heading">
            <div class="family-profile-heading-copy">
                <span class="family-profile-eyebrow">DOSSIERS / FAMILLE</span>
                <h2>Vue d’ensemble</h2>
                <p>Profil du titulaire et paramètres du contrat</p>
            </div>
            <div class="family-profile-reference">
                <span>NUMÉRO DE FAMILLE</span>
                <strong>{{@$resultat[0]->numfam ?? '—'}}</strong>
            </div>
        </header>
        <div class="tab-content modern-tab-content">
                <div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
                    <div class="card-body">
                        <div class="row modern-panel family-identity-panel">
                            <div class="col-md-9 family-identity-details">
                                <div class="family-identity-summary">
                                    <span class="family-identity-kicker"><i class="ti ti-user-shield"></i> TITULAIRE DU CONTRAT</span>
                                    <h3>{{@$resultat[0]->nom ?? 'Adhérent'}} {{@$resultat[0]->prenoms ?? ''}}</h3>
                                    <div class="family-identity-reference">
                                        <span>MATRICULE <strong>{{@$resultat[0]->matricule ?? '—'}}</strong></span>
                                        <span>FAMILLE <strong>{{@$resultat[0]->numfam ?? '—'}}</strong></span>
                                    </div>
                                </div>
                                <div class="family-identity-facts">
                                    <div class="family-identity-fact">
                                        <span>Police</span>
                                        <strong>{{@$resultat[0]->polrempl ?? '—'}}</strong>
                                    </div>
                                    <div class="family-identity-fact">
                                        <span>Compagnie</span>
                                        <strong>{{@$resultat[0]->libcomp ?? '—'}}</strong>
                                    </div>
                                    <div class="family-identity-fact">
                                        <span>N° de carte</span>
                                        <strong>{{@$resultat[0]->numcart ?? 'Aucun'}}</strong>
                                    </div>
                                    <div class="family-identity-fact">
                                        <span>Client</span>
                                        <strong>{{@$resultat[0]->nomcli ?? '—'}}</strong>
                                    </div>
                                    <div class="family-identity-fact">
                                        <span>Date d’adhésion</span>
                                        <strong>{{date_fr(@$resultat[0]->datadh ?? '')}}</strong>
                                    </div>
                                    <div class="family-identity-fact">
                                        <span>Incorporation</span>
                                        <strong>{{date_fr(@$resultat[0]->dateincorp ?? '')}}</strong>
                                    </div>
                                </div>
                                <div class="family-identity-statuses">
                                    <div class="family-identity-status">
                                        <span>Carte éditée</span>
                                        @if(@$resultat[0]->carte == 1)
                                            <label class="switch switch-primary">
                                                <span class="switch-label"><strong>Oui</strong></span>
                                                <input id="checkbox_carte_editee" type="checkbox" class="switch-input" checked disabled>
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"><i class="ti ti-check"></i></span>
                                                    <span class="switch-off"><i class="ti ti-x"></i></span>
                                                </span>
                                            </label>
                                        @else
                                            <label class="switch switch-primary">
                                                <span class="switch-label"><strong>Non</strong></span>
                                                <input id="checkbox_carte_editee" type="checkbox" class="switch-input" disabled>
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"><i class="ti ti-check"></i></span>
                                                    <span class="switch-off"><i class="ti ti-x"></i></span>
                                                </span>
                                            </label>
                                        @endif
                                    </div>
                                    <div class="family-identity-status">
                                        <span>Déjà assuré</span>
                                        <label class="switch switch-primary">
                                            <span class="switch-label"><strong>@if(@$resultat[0]->replik == 1) Oui @else Non @endif</strong></span>
                                            <input id="adherent_deja_assure" type="checkbox" class="switch-input" @if(@$resultat[0]->replik == 1) checked @endif>
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on"><i class="ti ti-check"></i></span>
                                                <span class="switch-off"><i class="ti ti-x"></i></span>
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 family-identity-photo">
                                <span class="family-identity-photo-label">PHOTO DU TITULAIRE</span>
                                <img @if($champs_desactive == '') onclick="selectionne_img_famille('photo_{{@$resultat[0]->matricule }}');" id="div_photo_{{@$resultat[0]->matricule }}" @endif class="modern-photo" alt="Photo de {{@$resultat[0]->nom ?? 'l’adhérent'}}" src="{{photo_assure(@$resultat[0]->matricule )}}">
                                <input style="display: none;" onchange="upload_image_famille('{{@$resultat[0]->matricule }}'); loadFile(event);" accept="image/png" name="photo_{{@$resultat[0]->matricule }}" id="photo_{{@$resultat[0]->matricule }}" type="file" />
                            </div>
                        </div>
                        <div class="family-content-section-heading">
                            <span>01</span>
                            <div>
                                <small>PROFIL & CONTRAT</small>
                                <h3>Informations de l’adhérent</h3>
                            </div>
                        </div>
                        <div class="row modern-panel family-contract-panel" style="font-size: 12pt; font-weight: bold;">
                            <div class="col-md-3 col-form-label">
                                <label for="status_adherent" class="form-label" style="font-size: 12pt;"><strong>Status adhérent * :</strong></label>
                                <select id="status_adherent" class="select2 form-select form-select-lg select2-hidden-accessible" data-select2-id="status_adherent" tabindex="-1" aria-hidden="true" {{$champs_desactive}}>
                                    <option @if(@$resultat[0]->status == 0) selected @endif value="0">En service</option>
                                    <option @if(@$resultat[0]->status == 1) selected @endif value="1">Retraité</option>
                                </select>
                            </div>

                            {{-- <div class="col-md-3 col-form-label">
                                <label for="apporteur" class="form-label" style="font-size: 12pt;"><strong>Apporteur (Commercial) * :</strong></label>
                                <select id="apporteur" class="select2 form-select form-select-lg" {{$champs_desactive}}>
                                    <option value="0">Sélectionnez le commercial</option>
                                    @foreach($commerciaux as $value)
                                    <option value="{{$value->codcom}}" @if($value->codcom == @$resultat[0]->codcom) { selected } @endif>{{$value->nomcom}}</option>
                                    @endforeach
                                </select>
                            </div> --}}
                            <div class="col-md-3 col-form-label">
                                <label for="datenais" class="form-label" style="font-size: 12pt;"><strong>Date de naissance * :</strong></label>
                                <input {{$champs_desactive}} style="font-weight: bold;" class="form-control" type="date" id="datenais" max="{{date('Y-m-d')}}" placeholder="Date de naissance" value="{{@$resultat[0]->datenais}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="lieunaiss" class="form-label" style="font-size: 12pt;"><strong>Lieu de naissance * :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="lieunaiss" placeholder="Lieu de naissance" value="{{@$resultat[0]->lieunaiss}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="residence" class="form-label" style="font-size: 12pt;"><strong>Résidence * :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="residence" placeholder="Résidence de l'assuré" value="{{@$resultat[0]->residence}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="idville" class="form-label" style="font-size: 12pt;"><strong>Ville :</strong></label>
                                <select {{$champs_desactive}} id="idville" name="idville" class="select2 form-select form-select-lg">
                                    <option value="">Sélectionnez la ville</option>
                                    @foreach($villes as $ville)
                                    <option value="{{ $ville->idville }}" @if((string) $ville->idville === (string) @$resultat[0]->idville) selected @endif>{{ $ville->nomville }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="tel" class="form-label" style="font-size: 12pt;"><strong>Téléphone * :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="tel" placeholder="Téléphone de l'assuré" value="{{@$resultat[0]->tel}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="email" class="form-label" style="font-size: 12pt;"><strong>Email :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="email" placeholder="Email de l'assuré" value="{{@$resultat[0]->email}}">
                            </div>
                            <div class="col-md-3 col-form-label pathologie_chronique">
                                <label for="sexe" class="form-label" style="font-size: 12pt;"><strong>Sexe :</strong></label>
                                <select {{$champs_desactive}} id="sexe" class="select2 form-select form-select-lg">
                                    <option value="0">Choisir le sexe</option>
                                    <option @if(@$resultat[0]->sexe == '1') selected @endif value="1">Masculin</option>
                                    <option @if(@$resultat[0]->sexe == '2') selected @endif value="2">Féminin</option>
                                </select>
                            </div>
                        </div>
                        {{-- <div class="family-content-section-heading">
                            <span>02</span>
                            <div>
                                <small>PAIEMENT</small>
                                <h3>Modalités de prélèvement</h3>
                            </div>
                        </div>
                        <div class="row modern-panel-danger family-payment-toggle-panel" style="font-size: 12pt; font-weight: bold;">
                            <div class="col-md-6 col-form-label family-payment-option">
                                <span class="family-payment-option-icon" aria-hidden="true"><i class="ti ti-cash-banknote"></i></span>
                                <label class="switch switch-primary">
                                    <span class="switch-label" style="font-size: 12pt;">
                                        <strong>Prélevé à la SOLDE</strong>
                                        <small class="family-payment-option-description">Retenue directe sur le salaire</small>
                                    </span>
                                    <input onclick="deselectionne_preleve_solde();" id="checkbox_preleve_solde" type="checkbox" class="switch-input" @if(@$resultat[0]->preleve == '1') checked="" @endif>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <div class="col-md-6 col-form-label family-payment-option">
                                <span class="family-payment-option-icon" aria-hidden="true"><i class="ti ti-building-bank"></i></span>
                                <label class="switch switch-primary">
                                    <span class="switch-label" style="font-size: 12pt;">
                                        <strong>Prélevé à la BANQUE</strong>
                                        <small class="family-payment-option-description">Débit sur le compte bancaire</small>
                                    </span>
                                    <input onclick="selectionne_preleve_solde();" id="checkbox_preleve_banque" type="checkbox" class="switch-input" @if(@$resultat[0]->prebanc == '1') checked="" @endif>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div> --}}
                        <div class="family-content-section-heading">
                            <span>02</span>
                            <div>
                                <small>PATHOLOGIE CHRONIQUE</small>
                                <h3>Informations sur les pathologies chroniques</h3>
                            </div>
                        </div>
                        <div class="row modern-panel family-payment-details-panel" style="font-size: 12pt; font-weight: bold;">
                            {{-- <div class="col-12 family-payment-details-heading">
                                <i class="ti ti-credit-card" aria-hidden="true"></i>
                                <div>
                                    <strong>Coordonnées de prélèvement</strong>
                                    <small>Renseignez les informations correspondant au mode sélectionné.</small>
                                </div>
                            </div>
                            <div class="col-md-3 col-form-label champs_solde">
                                <label for="matricule_solde" class="form-label" style="font-size: 12pt;"><strong>Matricule solde :</strong></label>
                                <input autocomplete="off" {{$champs_desactive}} style="font-weight: bold;" class="form-control" type="text" id="matricule_solde" placeholder="Matricule de la solde" value="{{@$resultat[0]->matprel}}">
                            </div>
                            <div class="col-md-3 col-form-label champs_banque">
                                <label for="code_guichet" class="form-label" style="font-size: 12pt;"><strong>Guichet :</strong></label>
                                <input autocomplete="off" {{$champs_desactive}} style="font-weight: bold;" class="form-control" type="text" id="code_guichet" placeholder="Code de guichet" value="{{@$resultat[0]->codguich}}">
                            </div>
                            <div class="col-md-3 col-form-label champs_banque">
                                <label for="num_compte" class="form-label" style="font-size: 12pt;"><strong>Numéro de compte :</strong></label>
                                <input autocomplete="off" {{$champs_desactive}} style="font-weight: bold;" class="form-control" type="text" id="num_compte" placeholder="Numéro de compte" value="{{@$resultat[0]->numcptbanq}}">
                            </div>
                            <div class="col-md-3 col-form-label champs_banque">
                                <label for="cle_rib" class="form-label" style="font-size: 12pt;"><strong>Clé RIB :</strong></label>
                                <input autocomplete="off" {{$champs_desactive}} style="font-weight: bold;" class="form-control" type="text" id="cle_rib" placeholder="Clé RIB" value="{{@$resultat[0]->clerib}}">
                            </div>
                            <div class="col-md-3 col-form-label champs_banque">
                                <label for="banque" class="form-label" style="font-size: 12pt;"><strong>Banque :</strong></label>
                                <select {{$champs_desactive}} id="banque" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez la banque</option>
                                    @foreach($banques as $value)
                                    <option @if($value->codbanq == @$resultat[0]->codbanq) selected @endif value="{{$value->codbanq}}">{{$value->libbanq}}</option>
                                    @endforeach
                                </select>
                            </div> --}}
                            <!-- <div class="form-check col-md-12 col-form-label">
                                <label class="switch switch-primary">
                                    <span class="switch-label"><strong>Majorer la prime</strong></span>
                                    <input onclick="affiche_champs_majoration_prime();" type="checkbox" class="switch-input" id="majore_prime">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                </label>
                            </div> -->
                            <div class="form-check col-md-12 col-form-label champs_majoration">
                                <label class="switch switch-primary">
                                    <span class="switch-label"><strong>Pathologie chronique</strong></span>
                                    <input onclick="affiche_champs_pathologie_chronique();" type="checkbox" class="switch-input" id="checkbox_pathologie_chronique">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="ti ti-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <div class="col-md-3 col-form-label pathologie_chronique">
                                <label for="taux_majoration" class="form-label" style="font-size: 12pt;"><strong>Taux Majoration :</strong></label>
                                <select {{$champs_desactive}} id="taux_majoration" class="select2 form-select form-select-lg">
                                    <option value="0">Pas de pathologie</option>
                                    <option value="10" @if(@$resultat[0]->taux_majoration == '10') selected @endif>10% de taux</option>
                                    <option value="20" @if(@$resultat[0]->taux_majoration == '20') selected @endif>20% de taux</option>
                                    <option value="30" @if(@$resultat[0]->taux_majoration == '30') selected @endif>30% de taux</option>
                                    <option value="65" @if(@$resultat[0]->taux_majoration == '65') selected @endif>65% de taux</option>
                                    <option value="70" @if(@$resultat[0]->taux_majoration == '70') selected @endif>70% de taux</option>
                                    <option value="80" @if(@$resultat[0]->taux_majoration == '80') selected @endif>80% de taux</option>
                                    <option value="90" @if(@$resultat[0]->taux_majoration == '90') selected @endif>90% de taux</option>
                                    <option value="100" @if(@$resultat[0]->taux_majoration == '100') selected @endif>100% de taux</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label pathologie_chronique">
                                <label for="accord_majoration" class="form-label" style="font-size: 12pt;"><strong>Accord de majoration :</strong></label>
                                <select {{$champs_desactive}} id="accord_majoration" class="select2 form-select form-select-lg">
                                    <option @if(@$resultat[0]->accord_patho == '0') selected @endif value="0">Choisir l'accord</option>
                                    <option @if(@$resultat[0]->accord_patho == '1') selected @endif value="1">Majoration acceptée</option>
                                    <option @if(@$resultat[0]->accord_patho == '2') selected @endif value="2">Majoration refusée</option>
                                    <option @if(@$resultat[0]->accord_patho == '3') selected @endif value="3">Majoration annulée</option>
                                    <option @if(@$resultat[0]->accord_patho == '4') selected @endif value="4">Accord de 24H</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label pathologie_chronique">
                                <label for="date_declaration" class="form-label" style="font-size: 12pt;"><strong>Date déclaration :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_declaration" value="{{@$resultat[0]->date_debut_patho}}" max="{{date('Y-m-d')}}">
                            </div>
                            <div class="col-md-3 col-form-label pathologie_chronique">
                                <label for="date_annulation" class="form-label" style="font-size: 12pt;"><strong>Date annulation :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_annulation" value="{{@$resultat[0]->date_fin_patho}}">
                            </div>
                            <div class="col-md-3 champs_majoration">
                                <label for="motif_majoration" class="form-label" style="font-size: 12pt;"><strong>Motif majoration :</strong></label>
                                <textarea {{$champs_desactive}} autocomplete="off" class="form-control" id="motif_majoration" rows="1" placeholder="Motif de la majoration">{{@$resultat[0]->motifmajor}}</textarea>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="type_tarification" class="form-label" style="font-size: 12pt;"><strong>Type de tarification * :</strong></label>
                                <select {{$champs_desactive}} id="type_tarification" class="select2 form-select form-select-lg">
                                    <option @if(@$resultat[0]->type_tarif == 'AM') selected @endif value="AM">Régime auto financé</option>
                                    <option @if(@$resultat[0]->type_tarif == 'AP') selected @endif value="AP">Régime assurance</option>
                                    <option @if(@$resultat[0]->type_tarif == 'N') selected @endif value="N">Régime normal</option>
                                    <option @if(@$resultat[0]->type_tarif == 'PB') selected @endif value="PB">Régime prime basse</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_individuel_accident" class="form-label" style="font-size: 12pt;"><strong>Date individuel accident :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_individuel_accident" placeholder="Date individuel accident" value="{{@$resultat[0]->dateincorpindivaccid}}">
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="produit_souscrit" class="form-label" style="font-size: 12pt;"><strong>Produit souscrit * :</strong></label>
                                <select onchange="affiche_prime_de_base();" id="produit_souscrit" class="select2 form-select form-select-lg">
                                    @foreach($produits as $value)
                                    <option @if($value->codprod == @$resultat[0]->codprod) selected @php $mtprod = $value->mtprod; @endphp @endif value="{{$value->codprod}}|{{$value->mtprod}}">{{$value->codprod}} | {{$value->libprod}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="matricule_cnam" class="form-label" style="font-size: 12pt;"><strong>Matricule CNAM :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" class="form-control" type="text" id="matricule_cnam" placeholder="Matricule CNAM" value="{{@$resultat[0]->matricule_cnam}}">
                            </div>
                            {{-- <div class="col-md-3 col-form-label">
                                <label for="mode_prelevement" class="form-label" style="font-size: 12pt;"><strong>Mode de prélèvement :</strong></label>
                                <select {{$champs_desactive}} id="mode_prelevement" class="select2 form-select form-select-lg">
                                    <option @if(@$resultat[0]->mode_paiement == '0') selected @endif value="0">Choisir</option>
                                    <option @if(@$resultat[0]->mode_paiement == '1') selected @endif value="1">Espèce</option>
                                    <option @if(@$resultat[0]->mode_paiement == '2') selected @endif value="2">Prélèvement</option>
                                    <option @if(@$resultat[0]->mode_paiement == '3') selected @endif value="3">Chèque</option>
                                </select>
                            </div> --}}
                            <div class="col-md-3 col-form-label select2-primary pathologie_chronique">
                                <label for="pathologie_chronique" class="form-label" style="font-size: 12pt;"><strong>Pathologies chroniques :</strong></label>
                                <select {{$champs_desactive}} id="pathologie_chronique" class="select2 form-select-primary select2-hidden-accessible" multiple="">
                                    @foreach($pathologie as $value)
                                    @php
                                        $code_declare = $all_model->verifie_si_code_pathologie_declare(@$resultat[0]->matricule, $value->codpat);
                                    @endphp
                                    <option value="{{$value->codpat}}" data-select2-id="{{$value->codpat}}" @if($code_declare != '') selected @endif>{{$value->libelle}} [ {{$value->codpat}} ] </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="family-content-section-heading">
                            <span>03</span>
                            <div>
                                <small>PLAFONDS DE L'ADHÉRENT EN PHARMACIE</small>
                                <h3>Informations sur les plafonds</h3>
                            </div>
                        </div>
                        <div class="row modern-panel family-limits-panel" style="font-size: 12pt; font-weight: bold;">
                            <div class="col-12 family-limits-heading">
                                <i class="ti ti-shield-check" aria-hidden="true"></i>
                                <div>
                                    <strong>Plafonds de remboursement</strong>
                                    <small>Limites de prise en charge individuelles et familiales.</small>
                                </div>
                            </div>
                            <div class="col-md-3 col-form-label family-limit-field">
                                <label for="plafond_mensuel_individuel" class="form-label" style="font-size: 12pt;"><strong>Plafond mensuel individuel *</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_mensuel_individuel" placeholder="Plafond individuel mensuel" value="{{@$resultat[0]->plafpharmacie}}">
                            </div>
                            <div class="col-md-3 col-form-label family-limit-field">
                                <label for="plafond_mensuel_famille" class="form-label" style="font-size: 12pt;"><strong>Plafond mensuel par famille *</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_mensuel_famille" placeholder="Plafond mensuel par famille" value="{{@$resultat[0]->plafond_mensuel_fam}}">
                            </div>
                            <div class="col-md-3 col-form-label family-limit-field">
                                <label for="plafond_annuel_individuel" class="form-label" style="font-size: 12pt;"><strong>Plafond annuel individuel *</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_annuel_individuel" placeholder="Plafond individuel annuel" value="{{@$resultat[0]->plafannuelpharm}}">
                            </div>
                            <div class="col-md-3 col-form-label family-limit-field">
                                <label for="plafond_annuel_famille" class="form-label" style="font-size: 12pt;"><strong>Plafond annuel par famille *</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="plafond_annuel_famille" placeholder="Saisir le matricule CONFORT" value="{{@$resultat[0]->plafond_annuel_fam}}">
                            </div>
                        </div>
                        <div class="family-content-section-heading">
                            <span>04</span>
                            <div>
                                <small>PRIME MENSUELLE</small>
                                <h3>Informations sur la prime mensuelle</h3>
                            </div>
                        </div>
                        <div class="row modern-panel family-premium-panel" style="font-size: 12pt; font-weight: bold;">
                            <div class="col-12 family-premium-heading">
                                <i class="ti ti-receipt-2" aria-hidden="true"></i>
                                <div>
                                    <strong>Composition de la prime mensuelle</strong>
                                    <small>La prime de base et les majorations composent le montant à prélever.</small>
                                </div>
                            </div>
                            <div class="col-12 prime-base-display" id="div_affiche_prime_de_base"></div>
                            <div class="col-md-2 col-form-label champs_majoration family-premium-field">
                                <label for="montant_pathologie" class="form-label" style="font-size: 12pt;"><strong>Montant patho. :</strong></label>
                                <input {{$champs_desactive}} oninput="calcul_prime_a_prelever();" autocomplete="off" style="color: red; font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="montant_pathologie" placeholder="Pathologie" value="{{@$resultat[0]->montmaj}}">
                            </div>
                            <div class="col-md-2 col-form-label champs_majoration family-premium-field">
                                <label for="montant_autre" class="form-label" style="font-size: 12pt;"><strong>Montant autre :</strong></label>
                                <input {{$champs_desactive}} oninput="calcul_prime_a_prelever();" autocomplete="off" style="color: red; font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="montant_autre" placeholder="Autre" value="{{@$resultat[0]->montmajautre}}">
                            </div>
                            <div class="col-md-3 col-form-label family-premium-field">
                                <label for="prime_acpci" class="form-label" style="font-size: 12pt;"><strong>Prime ACPCI :</strong></label>
                                <input {{$champs_desactive}} oninput="calcul_prime_a_prelever();" autocomplete="off" style="color: red; font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="prime_acpci" placeholder="Prime acpci" value="{{@$resultat[0]->majoration_acpci}}">
                            </div>
                            <div class="col-md-3 col-form-label family-premium-field">
                                <label for="prime_individuel_accident" class="form-label" style="font-size: 12pt;"><strong>Prime individuel accident :</strong></label>
                                <input {{$champs_desactive}} oninput="calcul_prime_a_prelever();" autocomplete="off" style="color: red; font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="prime_individuel_accident" placeholder="Prime individuel accident" value="{{@$resultat[0]->primeindivaccid}}">
                            </div>
                            <div class="col-md-2 col-form-label family-premium-field family-premium-field--total">
                                <label for="prime_a_prelever" class="form-label" style="font-size: 12pt;"><strong>Prime à prélever * :</strong></label>
                                <input {{$champs_desactive}} autocomplete="off" style="color: red; font-weight: bold; font-size: 14pt;" class="form-control champ_positif" type="number" id="prime_a_prelever" placeholder="Prime à prélever" value="{{@$resultat[0]->primeprelve}}">
                            </div>
                        </div>
                        <br>
                        @if($champs_desactive == "")
                        <div id="boutons_modifie_adherent" class="family-form-actions">
                            <div class="family-form-actions-copy">
                                <strong>Mettre à jour la fiche famille</strong>
                                <small>Vérifiez les plafonds et le montant de la prime avant validation.</small>
                            </div>
                            <div class="modern-actions">
                                <br>
                                <center>
                                    <button onclick="modifie_adherent_principal('{{@$resultat[0]->matricule}}');" type="button" class="btn rounded-pill family-save-button waves-effect waves-light">
                                        <i class="tf-icons ti ti-edit ti-xs me-1"></i> Modifier les informations de l'adhérent principal
                                    </button>
                                    <button onclick="affiche_toutes_informations_famille_assure('{{@$resultat[0]->numfam}}');" type="button" class="btn rounded-pill family-cancel-button waves-effect waves-light">
                                        <i class="tf-icons ti ti-x ti-xs me-1"></i> Annuler les modifications
                                    </button>
                                </center>
                                <br>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="tab-pane fade" id="beneficiaires" role="tabpanel">
                    <div class="row p-sm-4 p-0 espace_photo_beneficiaire modern-panel family-beneficiary-grid">
                        <div class="col-12 family-beneficiary-heading">
                            <div>
                                <strong>Membres de la famille</strong>
                                <small>Consultez le dossier individuel et le statut de chaque bénéficiaire.</small>
                            </div>
                            <span class="family-beneficiary-count" aria-label="{{ count($resultat) }} bénéficiaires">{{ count($resultat) }}</span>
                        </div>
                        @php $i = 1; @endphp
                        @foreach($resultat as $value)
                            <div class="col-sm-6 col-xl-4 mb-3">
                                <article class="family-beneficiary-card">
                                    <div class="family-beneficiary-card__top">
                                        <span class="family-beneficiary-card__index">Bénéficiaire {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</span>
                                        <div class="family-beneficiary-status-list">
                                            @if($value->datret)
                                                <span class="family-beneficiary-status family-beneficiary-status--inactive"><i class="ti ti-user-minus" aria-hidden="true"></i> Retiré le {{date_fr($value->datret)}}</span>
                                            @endif
                                            @if($value->datesuspend)
                                                <span class="family-beneficiary-status family-beneficiary-status--inactive"><i class="ti ti-player-pause" aria-hidden="true"></i> Suspendu le {{date_fr($value->datesuspend)}}</span>
                                            @endif
                                            @if((!$value->datret)&&(!$value->datesuspend))
                                                <span class="family-beneficiary-status family-beneficiary-status--active"><i class="ti ti-check" aria-hidden="true"></i> Actif</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="family-beneficiary-card__body">
                                        <button type="button" class="family-beneficiary-photo-button" aria-label="Afficher le dossier de {{ $value->nomassure }}" onclick="affiche_informations_beneficiaire('{{$value->matricule}}', '{{@$resultat[0]->confort}}', '{{@$resultat[0]->matricule_confort}}');">
                                            <img id="membre_{{$value->matricule}}" class="modern-photo" alt="{{ $value->nomassure }}" src="{{photo_assure($value->matricule)}}">
                                        </button>
                                        <h4 class="family-beneficiary-name">{{$value->nomassure}}</h4>
                                        <span class="family-beneficiary-number">Matricule : {{$value->matricule}}</span>
                                        <button type="button" class="family-beneficiary-open" onclick="affiche_informations_beneficiaire('{{$value->matricule}}', '{{@$resultat[0]->confort}}', '{{@$resultat[0]->matricule_confort}}');">
                                            <i class="ti ti-user-search" aria-hidden="true"></i> Ouvrir le dossier
                                        </button>
                                    </div>
                                </article>
                            </div>
                            @php $i++; @endphp
                        @endforeach
                    </div>
                    @if($champs_desactive == '')
                    <div class="row p-sm-4 p-0 espace_ajout_medicaments_interdits_declares modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-2 col-form-label">
                            <button onclick="annuler_ajout_medicaments_interdits_declares();" type="button" class="btn btn-dark waves-effect waves-light">
                                <i class="tf-icons ti ti-arrow-left ti-xs me-1"></i> Retour
                            </button>
                            <br>
                            <br>
                        </div>
                        <span class="badge rounded-pill bg-warning bg-glow" style="font-size: 14pt; font-weight: bold;">Ajout de médicaments déclarés ou interdits sur le matricule : <span id="matricule_medicaments"></span></span>
                        <div class="col-md-4 col-form-label">
                            <label for="medicaments_declares_ajout" class="form-label" style="font-size: 12pt;"><strong>Médicament déclaré * :</strong></label>
                            <input style="font-weight: bold;" class="form-control" type="text" id="medicaments_declares_ajout" placeholder="Saisir un médicament">
                            <div id="affiche_medicaments_declares"></div>
                        </div>
                        <div id="div_btn_ajoute_medicament_declare" class="col-md-1 col-form-label">
                            <br>
                            <button title="Ajouter le médicament déclaré" onclick="ajoute_medicament_declare();" type="button" class="btn btn-icon rounded-pill btn-info waves-effect waves-light">
                                <i class="tf-icons ti ti-plus"></i>
                            </button>
                        </div>
                        <div class="col-md-3 col-form-label">
                            <label for="medicaments_interdits_ajout" class="form-label" style="font-size: 12pt;"><strong>Médicament interdit * :</strong></label>
                            <input style="font-weight: bold;" class="form-control" type="text" id="medicaments_interdits_ajout" placeholder="Saisir un médicament">
                            <div id="affiche_medicaments_interdits"></div>
                        </div>
                        <div class="col-md-3 col-form-label">
                            <label for="motif_interdiction_medicament" class="form-label" style="font-size: 12pt;"><strong>Motif * :</strong></label>
                            <input style="font-weight: bold;" class="form-control" type="text" id="motif_interdiction_medicament" placeholder="Saisir un motif">
                        </div>
                        <div id="div_btn_ajoute_medicament_interdit" class="col-md-1 col-form-label">
                            <br>
                            <button title="Ajouter le médicament interdit" onclick="ajoute_medicament_interdit();" type="button" class="btn btn-icon rounded-pill btn-youtube waves-effect waves-light">
                                <i class="tf-icons ti ti-plus"></i>
                            </button>
                        </div>
                        <div id="retour_ajout_produits"></div>
                    </div>
                    <br>
                    @endif
                    @if($champs_desactive == '')
                    <div class="family-beneficiary-actions espace_photo_beneficiaire">
                        <div class="family-beneficiary-actions-copy">
                            <strong>Gestion des bénéficiaires</strong>
                            <small>Ajoutez un membre ou quittez cette fiche sans modifier les données.</small>
                        </div>
                        <div class="modern-actions">
                            <center>
                                <button onclick="nouveau_beneficiaire('{{@$resultat[0]->matricule}}', '{{$i}}', '{{@$resultat[0]->numfam}}');" type="button" class="btn rounded-pill family-add-beneficiary-button waves-effect">
                                    <i class="ti ti-user-plus me-1" aria-hidden="true"></i> Ajouter un bénéficiaire
                                </button>
                                <button onclick="affiche_toutes_informations_famille_assure('{{@$resultat[0]->numfam}}');" type="button" class="btn rounded-pill family-cancel-button waves-effect waves-light">
                                    <i class="tf-icons ti ti-x ti-xs me-1"></i> Annuler
                                </button>
                            </center>
                        </div>
                    </div>
                    @endif
                </div>
                @if($champs_desactive == '')
                <div class="tab-pane fade" id="carte_egaree" role="tabpanel">
                    <div class="row p-sm-4 p-0 modern-panel family-lost-cards-panel">
                        <div class="col-12">
                            <div class="family-lost-cards-heading">
                                <div class="family-lost-cards-heading-main">
                                    <span class="family-lost-cards-heading-icon">
                                        <i class="ti ti-credit-card-off" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <strong>Gestion des cartes égarées</strong>
                                        <small>Sélectionnez un membre pour lancer le remplacement de sa carte.</small>
                                    </div>
                                </div>
                                <span class="family-lost-cards-count" aria-label="{{ count($resultat) }} membres">{{ count($resultat) }}</span>
                            </div>
                            <div class="family-lost-cards-notice">
                                <i class="ti ti-alert-triangle" aria-hidden="true"></i>
                                <span>Le remplacement génère un nouveau matricule et rend l’ancien inutilisable. Une confirmation vous sera demandée avant l’opération.</span>
                            </div>
                        </div>
                        @php $i = 1; @endphp
                        @foreach($resultat as $value)
                            <div class="col-12 col-md-6 col-xl-4 mb-3">
                                <article class="family-lost-card">
                                    <span class="family-lost-card__index">{{$i}}</span>
                                    <img
                                        id="carte_membre_{{$value->matricule}}"
                                        onclick="carte_egaree_generation_autre_matricule('{{$value->matricule}}', '{{@$resultat[0]->numfam}}');"
                                        class="modern-photo family-lost-card__photo"
                                        src="{{photo_assure($value->matricule)}}"
                                        alt="Photo de {{$value->nomassure}}"
                                    >
                                    <div class="family-lost-card__details">
                                        <strong class="family-lost-card__name">{{$value->nomassure}}</strong>
                                        <span class="family-lost-card__number">Matricule : {{$value->matricule}}</span>
                                        @if($value->cartedesactive)
                                            <span class="family-lost-card__status family-lost-card__status--lost">
                                                <i class="ti ti-alert-circle" aria-hidden="true"></i> Carte égarée
                                            </span>
                                        @else
                                            <span class="family-lost-card__status">
                                                <i class="ti ti-circle-check" aria-hidden="true"></i> Carte active
                                            </span>
                                        @endif
                                        <button
                                            type="button"
                                            class="family-lost-card__action"
                                            onclick="carte_egaree_generation_autre_matricule('{{$value->matricule}}', '{{@$resultat[0]->numfam}}');"
                                        >
                                            <i class="ti ti-refresh" aria-hidden="true"></i> Remplacer la carte
                                        </button>
                                    </div>
                                </article>
                            </div>
                            @php $i++; @endphp
                        @endforeach
                    </div>
                </div>
                <div class="tab-pane fade" id="resiliation_suspension" role="tabpanel">
                    <div class="family-termination-panel">
                        <div class="family-termination-heading">
                            <span class="family-termination-heading-icon">
                                <i class="ti ti-user-x" aria-hidden="true"></i>
                            </span>
                            <div>
                                <strong>Résiliation et suspension</strong>
                                <small>Consultez le dossier, renseignez les dates et motifs, puis confirmez l’opération.</small>
                            </div>
                        </div>

                        <section class="family-termination-overview" aria-label="Informations du contrat et de la famille">
                            <div class="family-termination-overview-content">
                                <div class="family-termination-section-title">
                                    <i class="ti ti-file-description" aria-hidden="true"></i>
                                    <span>Informations du contrat et de la famille</span>
                                </div>
                                <div class="family-termination-facts">
                                    <div class="family-termination-fact"><span>Police</span><strong>{{@$resultat[0]->polrempl}}</strong></div>
                                    <div class="family-termination-fact"><span>Compagnie</span><strong>{{@$resultat[0]->libcomp}}</strong></div>
                                    <div class="family-termination-fact"><span>Police interne</span><strong>{{@$resultat[0]->numpol}}</strong></div>
                                    <div class="family-termination-fact"><span>Carte éditée</span><strong>@if(@$resultat[0]->carte == 1) Oui @else Non @endif</strong></div>
                                    <div class="family-termination-fact"><span>N° de carte</span><strong>{{@$resultat[0]->numcart ?? 'Aucun'}}</strong></div>
                                    <div class="family-termination-fact"><span>Client</span><strong>{{@$resultat[0]->nomcli}}</strong></div>
                                    <div class="family-termination-fact"><span>Adhésion</span><strong>{{date_fr(@$resultat[0]->datadh)}}</strong></div>
                                    <div class="family-termination-fact"><span>Incorporation</span><strong>{{date_fr(@$resultat[0]->dateincorp)}}</strong></div>
                                    <div class="family-termination-fact"><span>Famille</span><strong class="family-termination-reference">{{@$resultat[0]->numfam}}</strong></div>
                                    <div class="family-termination-fact"><span>Matricule</span><strong class="family-termination-reference">{{@$resultat[0]->matricule}}</strong></div>
                                    <div class="family-termination-fact"><span>Nom</span><strong>{{@$resultat[0]->nom}}</strong></div>
                                    <div class="family-termination-fact"><span>Prénoms</span><strong>{{@$resultat[0]->prenoms}}</strong></div>
                                </div>
                            </div>
                            <aside class="family-termination-photo">
                                <span>Photo du titulaire</span>
                                <img onclick="selectionne_img_famille('photo_{{@$resultat[0]->matricule}}');" id="div_photo_{{@$resultat[0]->matricule}}" class="modern-photo" src="{{photo_assure(@$resultat[0]->matricule)}}" alt="Photo de {{@$resultat[0]->nom}} {{@$resultat[0]->prenoms}}">
                                <small>Cliquer sur la photo pour la modifier</small>
                                <input style="display: none;" onchange="upload_image_famille('{{@$resultat[0]->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{@$resultat[0]->matricule}}" id="photo_{{@$resultat[0]->matricule}}" type="file" />
                            </aside>
                        </section>

                        <div class="family-termination-section-title family-termination-fields-title">
                            <i class="ti ti-calendar-event" aria-hidden="true"></i>
                            <span>Dates et motifs de l’opération</span>
                        </div>
                        <div class="family-termination-fields">
                            <article class="family-termination-field-card family-termination-field-card--suspension">
                                <div class="family-termination-field-heading">
                                    <span><i class="ti ti-player-pause" aria-hidden="true"></i></span>
                                    <div><strong>Suspension</strong><small>Interruption temporaire de la couverture</small></div>
                                </div>
                                <div class="family-termination-field">
                                    <label for="date_suspension_famille" class="form-label">Date de suspension</label>
                                    <input autocomplete="off" class="form-control" type="date" id="date_suspension_famille" placeholder="Date de suspension" value="{{@$resultat[0]->datesuspend}}">
                                </div>
                                <div class="family-termination-field">
                                    <label for="motif_suspension_famille" class="form-label">Motif de suspension</label>
                                    <textarea class="form-control" id="motif_suspension_famille" rows="3" placeholder="Précisez le motif de suspension">{{@$resultat[0]->motif_suspension}}</textarea>
                                </div>
                            </article>
                            <article class="family-termination-field-card family-termination-field-card--retrait">
                                <div class="family-termination-field-heading">
                                    <span><i class="ti ti-user-minus" aria-hidden="true"></i></span>
                                    <div><strong>Résiliation / retrait</strong><small>Fin de la couverture pour la famille</small></div>
                                </div>
                                <div class="family-termination-field">
                                    <label for="date_retrait_famille" class="form-label">Date de retrait</label>
                                    <input autocomplete="off" class="form-control" type="date" id="date_retrait_famille" placeholder="Date de retrait" value="{{@$resultat[0]->datret}}">
                                </div>
                                <div class="family-termination-field">
                                    <label for="motif_retrait_famille" class="form-label">Motif de retrait</label>
                                    <textarea class="form-control" id="motif_retrait_famille" rows="3" placeholder="Précisez le motif de retrait">{{@$resultat[0]->motif_retrait}}</textarea>
                                </div>
                            </article>
                        </div>

                        <div class="family-termination-confirm">
                            <span class="family-termination-confirm-icon"><i class="ti ti-alert-triangle" aria-hidden="true"></i></span>
                            <div class="family-termination-confirm-copy">
                                <strong>Confirmation requise</strong>
                                <small>Cette action s’applique à toute la famille. Cochez la case pour confirmer que vous souhaitez l’exécuter.</small>
                            </div>
                            <label class="switch switch-primary">
                                <span class="switch-label">Je confirme</span>
                                <input id="checkbox_validation_resiliation_famille" type="checkbox" class="switch-input">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"><i class="ti ti-check"></i></span>
                                    <span class="switch-off"><i class="ti ti-x"></i></span>
                                </span>
                            </label>
                        </div>

                        <div id="boutons_suspension_resiliation" class="family-termination-actions">
                            <div class="family-termination-actions-copy">
                                <strong>Prêt à appliquer la modification ?</strong>
                                <small>Vérifiez les dates et les motifs avant de continuer.</small>
                            </div>
                            <div class="family-termination-actions-buttons">
                                <button onclick="resiliation_suspension_famille('{{@$resultat[0]->numfam}}');" type="button" class="btn rounded-pill family-termination-submit waves-effect waves-light">
                                    <i class="tf-icons ti ti-check ti-xs me-1" aria-hidden="true"></i> Appliquer à toute la famille
                                </button>
                                <button onclick="affiche_toutes_informations_famille_assure('{{@$resultat[0]->numfam}}');" type="button" class="btn rounded-pill family-cancel-button family-termination-cancel waves-effect waves-light">
                                    <i class="tf-icons ti ti-x ti-xs me-1" aria-hidden="true"></i> Annuler l’opération
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="famille_confort" role="tabpanel">
                    <div class="divider divider-dashed">
                        <div class="divider-text">
                            <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge rounded-pill bg-dark">Informations de la famille de base</span>
                        </div>
                    </div>
                    <div class="row modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-2 col-form-label">Police :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->polrempl}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Compagnie :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->libcomp}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Police interne :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->numpol}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Carte éditée :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">@if(@$resultat[0]->carte == 1) Oui @else Non @endif</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">N° de carte :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->numcart ?? 'Aucun'}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Client :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->nomcli}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Adhésion :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$resultat[0]->datadh)}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Incoporation :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$resultat[0]->dateincorp)}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Famille :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$resultat[0]->numfam}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Matricule :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$resultat[0]->matricule}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Nom :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->nom}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Prénoms :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->prenoms}}</span></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <br>
                            <center>
                                <img onclick="selectionne_img_famille('photo_{{@$resultat[0]->matricule}}');" id="div_photo_{{@$resultat[0]->matricule}}" class="modern-photo" src="{{photo_assure(@$resultat[0]->matricule)}}">
                            </center><br>
                            <input style="display: none;" onchange="upload_image_famille('{{@$resultat[0]->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{@$resultat[0]->matricule}}" id="photo_{{@$resultat[0]->matricule}}" type="file" />
                        </div>
                    </div>
                    @if((@$resultat[0]->confort != 1)&&(@$resultat[0]->polrempl != '1262'))
                    <br>
                    <div class="row modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-12 col-form-label">
                            <label for="produit_souscrit_confort" class="form-label" style="font-size: 12pt;"><strong>Sélectionnez le produit confort souscrit par l'assuré :</strong></label>
                            <select id="produit_souscrit_confort" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez le produit</option>
                                @foreach($produits_confort as $value)
                                <option value="{{$value->codprod}}|{{$value->mtprod}}">{{$value->libprod}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <br>
                    <div class="row modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div id="boutons_suspension_resiliation" class="divider divider-dashed">
                            <div class="modern-actions">
                                <br>
                                <center>
                                    @if(@$resultat[0]->confort != 1)
                                    <button onclick="genere_famille_confort('{{@$resultat[0]->numfam}}', '{{@$resultat[0]->matricule}}');" type="button" class="btn rounded-pill btn-primary active waves-effect waves-light">
                                        <i class="tf-icons ti ti-umbrella ti-xs me-1"></i> Générer et lier la famille confort
                                    </button>
                                    <button onclick="affiche_toutes_informations_famille_assure('{{@$resultat[0]->numfam}}');" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light">
                                        <i class="tf-icons ti ti-x ti-xs me-1"></i> Annuler l'opération
                                    </button>
                                    @else
                                    <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge rounded-pill bg-dark">Informations de la famille confort</span>
                                    @endif
                                </center>
                                <br>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(@$resultat[0]->confort == 1)
                    @php
                        $matricule_confort = @$resultat[0]->matricule_confort;
                        $suite_req = " AND adherent.matricule = '$matricule_confort' ORDER BY codefiliation ASC ";
                        $infos_confort = $all_model->recherche_assure($suite_req);
                    @endphp
                    <div class="divider divider-dashed">
                        <div class="divider-text">
                            <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge rounded-pill bg-dark">Informations de la famille confort</span>
                        </div>
                    </div>
                    <div class="row modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-2 col-form-label">Police :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$infos_confort[0]->polrempl ?? ""}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Compagnie :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$infos_confort[0]->libcomp ?? ""}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Police interne :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$infos_confort[0]->numpol ?? ""}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Carte éditée :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">@if(@$infos_confort[0]->carte ?? "" == 1) Oui @else Non @endif</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">N° de carte :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$infos_confort[0]->numcart ?? 'Aucun'}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Client :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$infos_confort[0]->nomcli ?? ""}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Adhésion :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$infos_confort[0]->datadh)}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Incoporation :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$infos_confort[0]->dateincorp)}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Famille confort :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$infos_confort[0]->numfam ?? ""}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Matricule confort :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$infos_confort[0]->matricule ?? ""}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Nom :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$infos_confort[0]->nom ?? ""}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Prénoms :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$infos_confort[0]->prenoms ?? ""}}</span></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <br>
                            <center>
                                <img onclick="selectionne_img_famille('photo_{{@$resultat[0]->matricule}}');" id="div_photo_{{@$resultat[0]->matricule}}" class="modern-photo" src="{{photo_assure(@$resultat[0]->matricule)}}">
                            </center><br>
                            <input style="display: none;" onchange="upload_image_famille('{{@$resultat[0]->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{@$resultat[0]->matricule}}" id="photo_{{@$resultat[0]->matricule}}" type="file" />
                        </div>
                        <div id="boutons_suspension_resiliation" class="divider divider-dashed">
                            <div class="modern-actions">
                                <br>
                                <center>
                                    <button onclick="affiche_toutes_informations_famille_assure('{{@$infos_confort[0]->numfam ?? ''}}');" type="button" class="btn rounded-pill btn-primary active waves-effect waves-light">
                                        <i class="tf-icons ti ti-users ti-xs me-1"></i> Sélectionner & afficher toute cette famille confort
                                    </button>
                                    <button onclick="genere_famille_confort('{{@$resultat[0]->numfam}}', '{{@$resultat[0]->matricule}}');" type="button" class="btn rounded-pill btn-success active waves-effect waves-light">
                                        <i class="tf-icons ti ti-umbrella ti-xs me-1"></i> Générer et lier les membres confort
                                    </button>
                                    <button onclick="affiche_toutes_informations_famille_assure('{{@$resultat[0]->numfam ?? ''}}');" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light">
                                        <i class="tf-icons ti ti-x ti-xs me-1"></i> Annuler
                                    </button>
                                </center>
                                <br>
                            </div>
                        </div>
                        <input type="hidden" id="produit_souscrit_confort" value="{{@$infos_confort[0]->codprod ?? ''}}|{{@$infos_confort[0]->primbase ?? 0}}">
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<div id="div_retour_affiche_famille"></div>
<input type="hidden" id="prime_de_base" value="{{$mtprod ?? 0}}">
<input type="hidden" id="numfam" value="{{@$resultat[0]->numfam ?? ''}}">
<input type="hidden" id="matricule_confort_retrait" value="{{@$resultat[0]->matricule_confort ?? ''}}">
<input type="hidden" id="numfam_beneficiaire_medicament_ajout" value="">
<input type="hidden" id="matricule_beneficiaire_medicament_ajout" value="">
<input type="hidden" id="medicaments_declares_dernier" value="">
<input type="hidden" id="medicaments_interdits_dernier" value="">
<input type="hidden" id="action_autocomplete_medicaments_delacres_beneficiaire" value="{{('autocomplete_medicaments_delacres_beneficiaire')}}">
<input type="hidden" id="action_ajoute_medicament_declare" value="{{('ajoute_medicament_declare')}}">
<input type="hidden" id="action_ajoute_medicaments_interdits" value="{{('ajoute_medicaments_interdits')}}">

@if($champs_desactive == '')
<div class="modal fade" id="modalDecocherCartesFamille" tabindex="-1" aria-labelledby="modalDecocherCartesFamilleLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDecocherCartesFamilleLabel">Décocher les cartes de la famille</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">Sélectionnez les membres à décocher. Les membres non édités sont désactivés.</p>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th style="width: 45px;" class="text-center">
                                    <input type="checkbox" id="check_all_decocher_cartes">
                                </th>
                                <th>Matricule</th>
                                <th>Nom</th>
                                <th>Statut carte</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($resultat as $membre)
                            <tr>
                                <td class="text-center">
                                    <input
                                        type="checkbox"
                                        class="check_membre_decocher"
                                        value="{{$membre->matricule}}"
                                        @if(($membre->carte ?? 0) != 1) disabled @else checked @endif
                                    >
                                </td>
                                <td>{{$membre->matricule}}</td>
                                <td>{{$membre->nomassure}}</td>
                                <td>
                                    @if(($membre->carte ?? 0) == 1)
                                        <span class="badge bg-label-success">Carte éditée</span>
                                    @else
                                        <span class="badge bg-label-secondary">Déjà décochée</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-warning" onclick="valider_decocher_cartes_selectionnees();">
                    Confirmer le décochage
                </button>
            </div>
        </div>
    </div>
</div>
@endif
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
    if (!window.sogemadVilleAdherentUpdatePrefilterInstalled && $.ajaxPrefilter) {
        $.ajaxPrefilter(function(options) {
            var action = $('#action_modifie_adherent_principal').val() || 'modifie_adherent_principal';
            if (!options.url || options.url.indexOf(action) === -1) {
                return;
            }

            var idville = $('#idville').val() || '';
            if (typeof options.data === 'string') {
                options.data += (options.data ? '&' : '') + 'idville=' + encodeURIComponent(idville);
            } else if (window.FormData && options.data instanceof FormData) {
                options.data.set('idville', idville);
            } else {
                options.data = $.extend({}, options.data || {}, { idville: idville });
            }
        });
        window.sogemadVilleAdherentUpdatePrefilterInstalled = true;
    }

    $(function () {
        $('#medicaments_declares_ajout').autocomplete({
            source: $('#action_autocomplete_medicaments_delacres_beneficiaire').val(),
            minLength: 2,  // MINIMUM CARACTERE : 2
        });

        $('#medicaments_interdits_ajout').autocomplete({
            source: $('#action_autocomplete_medicaments_delacres_beneficiaire').val(),
            minLength: 2,  // MINIMUM CARACTERE : 2
        });
    });
</script>

<script>
    $(document).ready(function(){
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });

    $('html, body').animate({ scrollTop: $('#slide_famille').position().top }, 500);

    function affiche_carte_prime_de_base(montant)
    {
        var valeur = Number(montant);
        var montantFormate = new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 2 }).format(Number.isFinite(valeur) ? valeur : 0);
        var carte = $('<div>', { class: 'prime-base-card', role: 'status' });
        var libelle = $('<span>', { class: 'prime-base-card__label' });
        var icone = $('<i>', { class: 'ti ti-cash prime-base-card__icon', 'aria-hidden': 'true' });
        var montantAffiche = $('<strong>', { class: 'prime-base-card__amount' }).text(montantFormate);
        var devise = $('<span>', { class: 'prime-base-card__currency' }).text('F.CFA');

        libelle.append(icone, document.createTextNode('Prime de base'));
        montantAffiche.append(devise);
        carte.append(libelle, montantAffiche);
        $('#div_affiche_prime_de_base').empty().append(carte);
    }

    affiche_carte_prime_de_base($('#prime_de_base').val());
    var montant_pathologie = $('#montant_pathologie').val()*1;
    var montant_autre = $('#montant_autre').val()*1;
    var prime_acpci = $('#prime_acpci').val()*1;
    var prime_individuel_accident = $('#prime_individuel_accident').val()*1;
    var prime_de_base = $('#prime_de_base').val()*1;
    var prime_a_prelever = prime_de_base + montant_pathologie + montant_autre + prime_acpci + prime_individuel_accident;
    if(prime_a_prelever < 0){prime_a_prelever = 0;}
    // $('#prime_a_prelever').val(prime_a_prelever);

    // $(".champs_solde").hide();
    // $(".champs_banque").hide();
    // $(".champs_majoration").hide();
    // $(".pathologie_chronique").hide();
    $(".retour_creation_adherent").hide();
    $(".espace_photo_beneficiaire").show();
    $(".espace_ajout_medicaments_interdits_declares").hide();

    if ($("#checkbox_preleve_banque").is(':checked'))
    {
        $(".champs_banque").show(80);
    }else
    {
        $(".champs_banque").hide();
    }

    function affiche_champs_solde()
    {
        if($('#preleve_solde').is(':checked'))
        {
            $(".champs_banque").hide(100);
            $(".champs_solde").show(100);
            $("#preleve_banque").prop("checked", false);
        }else
        {
            $(".champs_solde").hide(100);
        }
    }

    function affiche_champs_banque()
    {
        if($('#preleve_banque').is(':checked'))
        {
            $(".champs_banque").show(100);
            $(".champs_solde").hide(100);
            $("#preleve_solde").prop("checked", false);
        }else
        {
            $(".champs_banque").hide(100);
        }
    }

    function affiche_champs_majoration_prime()
    {
        if($('#majore_prime').is(':checked'))
        {
            $(".champs_majoration").show(100);
        }else
        {
            $(".champs_majoration").hide(100);
            $(".pathologie_chronique").hide(100);
        }
    }

    function affiche_champs_pathologie_chronique()
    {
        if($('#checkbox_pathologie_chronique').is(':checked'))
        {
            $(".pathologie_chronique").show(100);
        }else
        {
            $(".pathologie_chronique").hide(100);
        }
    }

    function calcul_prime_a_prelever()
    {
        var montant_pathologie = $('#montant_pathologie').val()*1;
        var montant_autre = $('#montant_autre').val()*1;
        var prime_acpci = $('#prime_acpci').val()*1;
        var prime_individuel_accident = $('#prime_individuel_accident').val()*1;
        var prime_de_base = $('#prime_de_base').val()*1;

        var prime_a_prelever = prime_de_base + montant_pathologie + montant_autre + prime_acpci + prime_individuel_accident;
        if(prime_a_prelever < 0){prime_a_prelever = 0;}
        $('#prime_a_prelever').val(prime_a_prelever);
    }

    function affiche_prime_de_base()
    {
        var produit_select = $("#produit_souscrit").val();
        if(produit_select == '0')
        {
            $("#prime_de_base").val("0");
            $("#codprod").val("");
            $("#div_affiche_prime_de_base").hide(100);
            calcul_prime_a_prelever();
            return;
        }else
        {
            $("#div_affiche_prime_de_base").show(100);
        }
        var decoup = produit_select.split('|');
        $("#codprod").val(decoup[0]);
        $("#prime_de_base").val(decoup[1]);
        affiche_carte_prime_de_base(decoup[1]);
        calcul_prime_a_prelever();
    }

    function annuler_ajout_medicaments_interdits_declares()
    {
        affiche_informations_beneficiaire($("#matricule_beneficiaire_medicament_ajout").val());
        $(".espace_photo_beneficiaire").show(150);
        $(".espace_ajout_medicaments_interdits_declares").hide(150);
    }

    function ajoute_medicament_declare()
    {
        var medicaments_declares_ajout = $("#medicaments_declares_ajout").val();
        var matricule_beneficiaire_medicament_ajout = $("#matricule_beneficiaire_medicament_ajout").val();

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

        if (medicaments_declares_ajout.replace(/\s+/g, '') == '')
        {
            $("#medicaments_declares_ajout").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez puis sélectionnez un produit dans ce champ svp.</font>'
            })
            return;
        }

        $("#div_btn_ajoute_medicament_declare").hide(150);
        $("#div_btn_ajoute_medicament_interdit").hide(150);
        $("#retour_ajout_produits").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_ajoute_medicament_declare").val(),
            data: { 'medicaments_declares_ajout': medicaments_declares_ajout, 'matricule_beneficiaire_medicament_ajout': matricule_beneficiaire_medicament_ajout },
            type: 'post',
            success: function(response) {
                $("#retour_ajout_produits").html(response);
                $("#div_btn_ajoute_medicament_declare").show(150);
                $("#div_btn_ajoute_medicament_interdit").show(150);

                if ($("#status").val() == 'erreur')
                {
                    $("#medicaments_declares_ajout").focus();
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })
                    return;
                }

                var decoup = medicaments_declares_ajout.split(' | ');
                var garde = '| <span style="color: #00bad1; font-weight: bold;">'+decoup[1]+"</span>"+'<br>'+$("#medicaments_declares_dernier").val();
                $("#medicaments_declares_dernier").val(garde);
                $("#affiche_medicaments_declares").html(garde);
                $("#medicaments_declares_ajout").val("");

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Médicament déclaré ajouté avec succès.</font>'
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
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }

    function ajoute_medicament_interdit()
    {
        var medicaments_interdits_ajout = $("#medicaments_interdits_ajout").val();
        var motif_interdiction_medicament = $("#motif_interdiction_medicament").val();
        var matricule_beneficiaire_medicament_ajout = $("#matricule_beneficiaire_medicament_ajout").val();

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

        if (medicaments_interdits_ajout.replace(/\s+/g, '') == '')
        {
            $("#medicaments_interdits_ajout").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez puis sélectionnez un produit dans ce champ svp.</font>'
            })
            return;
        }

        if (motif_interdiction_medicament.replace(/\s+/g, '') == '')
        {
            $("#motif_interdiction_medicament").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif de l\'interdiction de ce médicament à l\'assuré svp.</font>'
            })
            return;
        }

        $("#div_btn_ajoute_medicament_declare").hide(150);
        $("#div_btn_ajoute_medicament_interdit").hide(150);
        $("#retour_ajout_produits").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_ajoute_medicaments_interdits").val(),
            data: {
                    'medicaments_interdits_ajout': medicaments_interdits_ajout,
                    'matricule_beneficiaire_medicament_ajout': matricule_beneficiaire_medicament_ajout,
                    'motif_interdiction_medicament': motif_interdiction_medicament
                },
            type: 'post',
            success: function(response) {
                $("#retour_ajout_produits").html(response);
                $("#div_btn_ajoute_medicament_declare").show(150);
                $("#div_btn_ajoute_medicament_interdit").show(150);

                if ($("#status").val() == 'erreur')
                {
                    $("#medicaments_interdits_ajout").focus();
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })
                    return;
                }

                var decoup = medicaments_interdits_ajout.split(' | ');
                var garde = '| <span style="color: red; font-weight: bold;">'+decoup[1]+"</span>"+'<br>'+$("#medicaments_interdits_dernier").val();
                $("#medicaments_interdits_dernier").val(garde);
                $("#affiche_medicaments_interdits").html(garde);

                $("#medicaments_interdits_ajout").val("");
                $("#motif_interdiction_medicament").val("");

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Le médicament a été interdit avec succès pour cet assuré.</font>'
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
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }

    function deselectionne_preleve_solde()
    {
        if ($("#checkbox_preleve_solde").is(':checked'))
        {
            $("#checkbox_preleve_solde").prop("checked", true);
            $(".champs_banque").hide(80);
        }
        else
        {
            $("#checkbox_preleve_solde").prop("checked", false);
            $("#checkbox_preleve_banque").prop("checked", false);
            $(".champs_banque").hide(80);
        }
    }

    function selectionne_preleve_solde()
    {
        if ($("#checkbox_preleve_banque").is(':checked'))
        {
            $("#checkbox_preleve_solde").prop("checked", true);
            $("#checkbox_preleve_banque").prop("checked", true);
            $(".champs_banque").show(80);
        }
        else
        {
            $("#checkbox_preleve_banque").prop("checked", false);
            $(".champs_banque").hide(80);
        }
    }


    function marquer_famille_a_editer(numfam)
    {
        Swal.fire({
            title: 'Confirmation',
            text: 'Voulez-vous marquer tous les bénéficiaires de cette famille pour éditer leur carte ?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#073454',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, confirmer',
            cancelButtonText: 'Annuler',
        }).then((result) => {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: $('#action_marquer_famille_a_editer').val(),
                data: { numfam: numfam },
                type: 'post',
                success: function(response) {
                    if (response && response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '<font style="font-size: 12pt;">' + (response.message || 'Mise à jour effectuée.') + '</font>',
                            showConfirmButton: true,
                            timer: 7000,
                        });
                        return;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: '<font style="font-size: 12pt;">' + (response.message || 'Erreur lors de la mise à jour.') + '</font>',
                        showConfirmButton: true,
                        timer: 7000,
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: '<font style="font-size: 12pt;">Erreur serveur lors du marquage de la famille.</font>',
                        showConfirmButton: true,
                        timer: 7000,
                    });
                }
            });
        });
    }


 function ouvrir_modal_decocher_cartes()
    {
        $('#modalDecocherCartesFamille').modal('show');
    }

    function fermer_modal_decocher_cartes_et(callback)
    {
        var $modal = $('#modalDecocherCartesFamille');
        var termine = false;

        function finaliser_fermeture() {
            if (termine) {
                return;
            }
            termine = true;
            if ($('.modal.show').not($modal).length) {
                $('body').addClass('modal-open');
            }
            if (typeof callback === 'function') {
                callback();
            }
        }

        $modal.off('hidden.bs.modal.decocher').one('hidden.bs.modal.decocher', function() {
            finaliser_fermeture();
        });

        if (window.bootstrap && window.bootstrap.Modal) {
            var modalElement = $modal.get(0);
            if (modalElement) {
                var modalInstance = window.bootstrap.Modal.getInstance(modalElement) || new window.bootstrap.Modal(modalElement);
                modalInstance.hide();
            } else {
                $modal.modal('hide');
            }
        } else {
            $modal.modal('hide');
        }

        setTimeout(function() {
            finaliser_fermeture();
        }, 450);
    }

    $(document).off('hidden.bs.modal.decocherRestore', '#modalDecocherCartesFamille').on('hidden.bs.modal.decocherRestore', '#modalDecocherCartesFamille', function() {
        if ($('.modal.show').not(this).length) {
            $('body').addClass('modal-open');
        }
    });

    $(document).on('change', '#check_all_decocher_cartes', function() {
        var checked = $(this).is(':checked');
        $('.check_membre_decocher:not(:disabled)').prop('checked', checked);
    });

    function valider_decocher_cartes_selectionnees()
    {
        var matricules = [];
        $('.check_membre_decocher:checked').each(function() {
            matricules.push($(this).val());
        });

        if (!matricules.length) {
            Swal.fire({
                icon: 'warning',
                title: '<font style="font-size: 12pt;">Veuillez cocher au moins un membre.</font>',
            });
            return;
        }

        Swal.fire({
            title: 'Confirmation',
            text: 'Voulez-vous décocher les cartes sélectionnées ? ',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#b45309',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Oui, confirmer',
            cancelButtonText: 'Annuler',
        }).then((result) => {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: $('#action_decocher_cartes_famille').val(),
                type: 'post',
                data: {
                    matricules: matricules,
                    numfam: $('#numfam').val()
                },
                success: function(response) {
                    if (response && response.success) {
                        fermer_modal_decocher_cartes_et(function() {
                            Swal.fire({
                                icon: 'success',
                                title: '<font style="font-size: 12pt;">' + (response.message || 'Cartes décochées.') + '</font>',
                                timer: 5000,
                                showConfirmButton: true,
                            });

                            if (typeof affiche_toutes_informations_famille_assure === 'function') {
                                affiche_toutes_informations_famille_assure($('#numfam').val());
                            }
                        });
                        return;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: '<font style="font-size: 12pt;">' + (response.message || 'Échec du décochage.') + '</font>',
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: '<font style="font-size: 12pt;">Erreur serveur lors du décochage.</font>',
                    });
                }
            });
        });
    }
</script>
