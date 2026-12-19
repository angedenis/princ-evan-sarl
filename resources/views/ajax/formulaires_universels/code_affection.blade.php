<style>
        .btn-modern-primary.is-loading {
            opacity: 0.7;
            cursor: not-allowed;
            pointer-events: none;
        }
        .btn-modern-primary .btn-spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: none;
            margin-left: 8px;
        }
        .btn-modern-primary.is-loading .btn-spinner {
            display: inline-block;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    .alert-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 16px;
        padding: 1.8rem 2rem;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.25);
        color: white;
        animation: slideDown 0.5s ease-out;
        margin-bottom: 2rem;
    }

    .alert-modern-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 0.8rem;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .alert-modern-content {
        font-size: 1.05rem;
        line-height: 1.6;
        background: rgba(255, 255, 255, 0.15);
        padding: 1rem 1.5rem;
        border-radius: 10px;
        backdrop-filter: blur(10px);
    }

    .breadcrumb-modern {
        background: white;
        border-radius: 12px;
        padding: 1.2rem 1.8rem;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
    }

    .breadcrumb-modern a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .breadcrumb-modern a:hover {
        color: #764ba2;
        transform: translateX(3px);
    }

    .breadcrumb-modern-text {
        font-size: 1.3rem;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .modern-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.15);
        border: none;
        transition: all 0.3s ease;
        animation: fadeIn 0.6s ease-out;
    }

    .modern-card:hover {
        box-shadow: 0 15px 50px rgba(102, 126, 234, 0.25);
        transform: translateY(-3px);
    }

    .form-group-modern {
        display: flex;
        gap: 1.5rem;
        align-items: flex-end;
        flex-wrap: wrap;
    }

    .form-group-item {
        flex: 1;
        min-width: 200px;
    }

    .form-label-modern {
        font-size: 1.1rem;
        font-weight: 700;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.8rem;
    }

    .form-label-modern .required {
        color: #ef4444;
    }

    .input-modern {
        width: 100%;
        padding: 1rem 1.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: white;
    }

    .input-modern:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .input-modern::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    .btn-modern-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 1rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.35);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
        cursor: pointer;
    }

    .btn-modern-primary:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        box-shadow: 0 12px 32px rgba(102, 126, 234, 0.45);
        transform: translateY(-3px);
        color: white;
    }

    .btn-modern-primary:active {
        transform: translateY(-1px);
    }

    .result-container {
        margin-top: 2rem;
        animation: slideUp 0.5s ease-out;
    }

    .prescription-page {
        max-width: 1440px;
        margin: 0 auto;
    }

    .prescription-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .prescription-heading-title {
        margin: 0;
        color: #1e293b;
        font-size: 1.35rem;
        font-weight: 750;
        letter-spacing: -0.02em;
    }

    .prescription-heading-copy {
        margin: 0.35rem 0 0;
        color: #64748b;
        font-size: 0.95rem;
    }

    .prescription-heading-actions {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
    }

    .prescription-mode-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.6rem 0.9rem;
        border: 1px solid #dbe3f0;
        border-radius: 0.65rem;
        background: #fff;
        color: #475569;
        font-size: 0.88rem;
        font-weight: 650;
        transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        white-space: nowrap;
    }

    .prescription-mode-button:hover {
        border-color: #c7d2fe;
        background: #f5f6ff;
        color: #4f46e5;
    }

    .prescription-mode-button.is-active {
        border-color: #c7d2fe;
        background: #eef2ff;
        color: #4338ca;
    }

    .prescription-count {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        flex: 0 0 auto;
        padding: 0.55rem 0.85rem;
        border: 1px solid #dbeafe;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .prescription-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .prescription-table thead th {
        padding: 0.9rem 1rem;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #64748b;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.055em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .prescription-table thead th:first-child {
        border-radius: 0.75rem 0 0 0;
    }

    .prescription-table thead th:last-child {
        border-radius: 0 0.75rem 0 0;
    }

    .prescription-table tbody td {
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        vertical-align: middle;
    }

    .prescription-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .prescription-table tbody tr:hover {
        background: #f8faff;
    }

    .prescription-bon-number {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        color: #334155;
        font-weight: 700;
    }

    .prescription-bon-number i {
        color: #6366f1;
        font-size: 1.15rem;
    }

    .prescription-pending {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.4rem 0.65rem;
        border: 1px solid #fde68a;
        border-radius: 999px;
        background: #fffbeb;
        color: #92400e;
        font-size: 0.82rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .prescription-pending::before {
        width: 0.45rem;
        height: 0.45rem;
        border-radius: 50%;
        background: #f59e0b;
        content: "";
    }

    .prescription-add-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.55rem 0.85rem;
        border: 0;
        border-radius: 0.65rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.22);
        color: #fff;
        font-size: 0.86rem;
        font-weight: 650;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        white-space: nowrap;
    }

    .prescription-add-button:hover {
        transform: translateY(-1px);
        box-shadow: 0 7px 16px rgba(102, 126, 234, 0.3);
        color: #fff;
    }

    .prescription-empty {
        padding: 2.5rem 1rem;
        border: 1px dashed #cbd5e1;
        border-radius: 0.9rem;
        background: #f8fafc;
        text-align: center;
    }

    .prescription-empty-icon {
        display: inline-grid;
        width: 3rem;
        height: 3rem;
        place-items: center;
        margin-bottom: 0.75rem;
        border-radius: 50%;
        background: #dcfce7;
        color: #15803d;
        font-size: 1.5rem;
    }

    .prescription-empty-title {
        margin: 0;
        color: #1e293b;
        font-weight: 700;
    }

    .prescription-empty-copy {
        margin: 0.35rem 0 0;
        color: #64748b;
    }

    @media (max-width: 767.98px) {
        .prescription-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .prescription-card {
            padding: 1rem;
        }

        .prescription-table thead th,
        .prescription-table tbody td {
            padding: 0.75rem 0.65rem;
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .modern-card {
            padding: 1.5rem;
        }

        .form-group-modern {
            flex-direction: column;
            gap: 1rem;
        }

        .form-group-item {
            min-width: 100%;
        }

        .btn-modern-primary {
            width: 100%;
            justify-content: center;
        }

        .btn-modern-primary.is-loading {
            opacity: 0.7;
            cursor: not-allowed;
            pointer-events: none;
        }

        .btn-modern-primary .btn-spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: none;
        }

        .btn-modern-primary.is-loading .btn-spinner {
            display: inline-block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    }

    .prescription-page {
        --clinic-blue: #1d78a9;
        --clinic-blue-dark: #155d87;
        --clinic-ink: #203d50;
        --clinic-muted: #668093;
        --clinic-line: #e6e8ec;
        max-width: 1480px;
        padding-top: 20px;
        color: var(--clinic-ink);
    }

    .prescription-page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
        padding: 0 0 20px;
        border-bottom: 1px solid var(--clinic-line);
    }

    .prescription-page-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: var(--clinic-blue);
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .prescription-page-title {
        margin: 0;
        color: var(--clinic-ink);
        font-size: clamp(1.55rem, 3vw, 2.1rem);
        font-weight: 760;
        letter-spacing: -0.04em;
    }

    .prescription-page-copy {
        margin: 7px 0 0;
        color: var(--clinic-muted);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .prescription-home-button {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 14px;
        border: 1px solid #cbdde8;
        border-radius: 8px;
        background: #fff;
        color: var(--clinic-blue-dark);
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
    }

    .prescription-home-button:hover {
        border-color: #9dbdd0;
        background: #f2f7fa;
        color: #174e72;
    }

    .prescription-page .modern-card {
        padding: clamp(18px, 2.6vw, 30px);
        border: 1px solid var(--clinic-line);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 26px rgba(29, 57, 78, 0.055);
        animation: none;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .prescription-page .modern-card:hover {
        transform: none;
        border-color: #cbdde8;
        box-shadow: 0 8px 26px rgba(29, 57, 78, 0.07);
    }

    .prescription-page .prescription-heading {
        align-items: flex-start;
        margin-bottom: 22px;
    }

    .prescription-page .prescription-heading-title {
        color: var(--clinic-ink);
        font-size: 1.08rem;
        font-weight: 760;
        letter-spacing: -0.02em;
    }

    .prescription-page .prescription-heading-copy {
        color: var(--clinic-muted);
        font-size: 0.83rem;
    }

    .prescription-page .prescription-mode-button {
        border-color: #cbdde8;
        border-radius: 8px;
        background: #fff;
        color: #426277;
        font-size: 0.8rem;
        transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease;
    }

    .prescription-page .prescription-mode-button:hover,
    .prescription-page .prescription-mode-button.is-active {
        border-color: #b7d5e5;
        background: #edf6fb;
        color: var(--clinic-blue-dark);
    }

    .prescription-page .prescription-count {
        border-color: #cfe2ed;
        border-radius: 8px;
        background: #f1f7fb;
        color: var(--clinic-blue-dark);
        font-size: 0.78rem;
    }

    .prescription-page .prescription-count i {
        color: var(--clinic-blue);
    }

    .prescription-page .table-responsive {
        border: 1px solid var(--clinic-line);
        border-radius: 11px;
    }

    .prescription-page .prescription-table thead th {
        padding: 13px 15px;
        border-bottom: 1px solid #d5e5ed;
        background: #f2f7fa;
        color: #526e80;
        font-size: 0.68rem;
        letter-spacing: 0.075em;
    }

    .prescription-page .prescription-table thead th:first-child {
        border-radius: 10px 0 0 0;
    }

    .prescription-page .prescription-table thead th:last-child {
        border-radius: 0 10px 0 0;
    }

    .prescription-page .prescription-table tbody td {
        padding: 14px 15px;
        border-bottom-color: #edf2f5;
        color: #405d70;
        font-size: 0.83rem;
    }

    .prescription-page .prescription-table tbody tr:hover td {
        background: #f7fbfd;
    }

    .prescription-page .prescription-bon-number {
        color: var(--clinic-ink);
    }

    .prescription-page .prescription-bon-number i {
        color: var(--clinic-blue);
    }

    .prescription-page .prescription-pending {
        border-color: #f2dfb6;
        background: #fff9eb;
        color: #8a641b;
        font-size: 0.74rem;
    }

    .prescription-page .prescription-pending::before {
        background: #d7a53b;
    }

    .prescription-page .prescription-add-button,
    .prescription-page .btn-modern-primary {
        border: 1px solid var(--clinic-blue-dark);
        border-radius: 8px;
        background: var(--clinic-blue-dark);
        box-shadow: none;
        color: #fff;
        font-size: 0.8rem;
        font-weight: 700;
        transition: background-color 0.16s ease, border-color 0.16s ease;
    }

    .prescription-page .prescription-add-button:hover,
    .prescription-page .btn-modern-primary:hover {
        transform: none;
        border-color: #104c70;
        background: #104c70;
        box-shadow: none;
        color: #fff;
    }

    .prescription-page .prescription-empty {
        padding: 2.3rem 1rem;
        border-color: #cbdde8;
        border-radius: 12px;
        background: #f7fafc;
    }

    .prescription-page .prescription-empty-icon {
        background: #e8f3f8;
        color: var(--clinic-blue);
    }

    .prescription-page .prescription-empty-title {
        color: var(--clinic-ink);
    }

    .prescription-page .prescription-empty-copy {
        color: var(--clinic-muted);
        font-size: 0.84rem;
    }

    .prescription-page .form-label-modern {
        color: #3d596d;
        font-size: 0.85rem;
    }

    .prescription-page .form-label-modern > i {
        color: var(--clinic-blue);
    }

    .prescription-page .input-modern {
        min-height: 48px;
        padding: 0.75rem 1rem;
        border: 1px solid #cbdce5;
        border-radius: 9px;
        color: var(--clinic-ink);
        font-size: 0.9rem;
        box-shadow: none;
    }

    .prescription-page .input-modern:focus {
        border-color: var(--clinic-blue);
        box-shadow: 0 0 0 3px rgba(29, 120, 169, 0.12);
        transform: none;
    }

    .prescription-page .btn-modern-primary.is-loading {
        opacity: 0.72;
        cursor: not-allowed;
        pointer-events: none;
    }

    .prescription-page .btn-modern-primary .btn-spinner {
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255, 255, 255, 0.42);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        display: none;
        margin-left: 8px;
    }

    .prescription-page .btn-modern-primary.is-loading .btn-spinner {
        display: inline-block;
    }

    @media (max-width: 767.98px) {
        .prescription-page { padding-top: 14px; }
        .prescription-page-heading { align-items: flex-start; }
        .prescription-page .prescription-heading { flex-direction: column; }
        .prescription-page .prescription-heading-actions { width: 100%; }
        .prescription-page .prescription-count { white-space: nowrap; }
        .prescription-page .prescription-add-button { white-space: normal; }
        .prescription-page .prescription-table thead th,
        .prescription-page .prescription-table tbody td { padding: 11px 9px; }
    }

    .prescription-page-heading {
        position: relative;
        overflow: hidden;
        min-height: 190px;
        align-items: center;
        margin-bottom: 26px;
        padding: 30px clamp(22px, 4vw, 48px);
        border: 0;
        border-radius: 20px;
        background: linear-gradient(118deg, #124d72 0%, #176b97 58%, #278bb4 100%);
        box-shadow: 0 16px 34px rgba(21, 93, 135, 0.18);
    }

    .prescription-page-heading::after {
        position: absolute;
        top: -105px;
        right: 12%;
        width: 300px;
        height: 300px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 50%;
        box-shadow: 0 0 0 28px rgba(255, 255, 255, 0.045), 0 0 0 62px rgba(255, 255, 255, 0.035);
        content: "";
    }

    .prescription-page-heading > div,
    .prescription-page-heading > button {
        position: relative;
        z-index: 1;
    }

    .prescription-page .prescription-page-eyebrow {
        color: #bce2f3;
    }

    .prescription-page .prescription-page-title {
        color: #fff;
        font-size: clamp(1.8rem, 3.8vw, 2.7rem);
    }

    .prescription-page .prescription-page-copy {
        max-width: 620px;
        color: rgba(255, 255, 255, 0.79);
        font-size: 0.94rem;
    }

    .prescription-page .prescription-home-button {
        border-color: rgba(255, 255, 255, 0.36);
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        backdrop-filter: blur(8px);
    }

    .prescription-page .prescription-home-button:hover {
        border-color: rgba(255, 255, 255, 0.6);
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    .prescription-page #bons-sans-prescription {
        padding: 0;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .prescription-page #bons-sans-prescription:hover {
        border: 0;
        box-shadow: none;
    }

    .prescription-page #bons-sans-prescription .prescription-heading {
        align-items: center;
        margin: 0 0 16px;
        padding: 0 2px;
    }

    .prescription-page #bons-sans-prescription .prescription-heading-title {
        font-size: 1.22rem;
    }

    .prescription-page .prescription-heading-actions {
        gap: 9px;
    }

    .prescription-page .prescription-count {
        min-height: 38px;
        align-items: center;
        padding: 0 12px;
        border-radius: 999px;
        background: #e7f2f8;
    }

    .prescription-page .prescription-mode-button {
        min-height: 38px;
        padding: 0 12px;
    }

    .prescription-record-list {
        display: grid;
        gap: 11px;
    }

    .prescription-record {
        display: grid;
        grid-template-columns: 48px minmax(140px, 0.8fr) minmax(220px, 1.4fr) auto;
        align-items: center;
        gap: 16px;
        padding: 16px;
        border: 1px solid #dce8ee;
        border-radius: 13px;
        background: #fff;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    .prescription-record:hover {
        transform: translateY(-1px);
        border-color: #b8d5e4;
        box-shadow: 0 8px 20px rgba(29, 57, 78, 0.07);
    }

    .prescription-record-icon {
        display: grid;
        width: 46px;
        height: 46px;
        place-items: center;
        border-radius: 13px;
        background: #e8f3f8;
        color: #1d78a9;
        font-size: 1.25rem;
    }

    .prescription-record-main {
        display: flex;
        min-width: 0;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px 9px;
    }

    .prescription-record-label {
        width: 100%;
        color: #718696;
        font-size: 0.66rem;
        font-weight: 750;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .prescription-record-number {
        color: #203d50;
        font-size: 0.95rem;
        font-weight: 780;
        overflow-wrap: anywhere;
    }

    .prescription-record-details {
        display: grid;
        grid-template-columns: minmax(115px, 0.75fr) minmax(0, 1.25fr);
        gap: 12px;
    }

    .prescription-record-detail {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 4px;
    }

    .prescription-record-detail span {
        color: #718696;
        font-size: 0.66rem;
        font-weight: 750;
        letter-spacing: 0.065em;
        text-transform: uppercase;
    }

    .prescription-record-detail strong {
        color: #405d70;
        font-size: 0.79rem;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .prescription-page .prescription-add-button {
        min-height: 40px;
        padding: 0 13px;
        border-radius: 8px;
    }

    .prescription-page #recherche-manuelle-bon {
        border-left: 5px solid #1d78a9;
        background: linear-gradient(135deg, #f8fbfd 0%, #fff 58%);
    }

    .prescription-page #recherche-manuelle-bon .prescription-heading {
        align-items: center;
        padding-bottom: 16px;
        border-bottom: 1px solid #e4edf2;
    }

    .prescription-page #recherche-manuelle-bon .form-group-modern {
        align-items: flex-end;
        gap: 12px;
    }

    .prescription-page #recherche-manuelle-bon .form-group-item {
        min-width: 0;
    }

    .prescription-page .prescription-empty {
        border: 1px dashed #b9d1df;
        background: #f7fafc;
    }

    @media (max-width: 991.98px) {
        .prescription-record {
            grid-template-columns: 46px minmax(0, 1fr) auto;
        }

        .prescription-record-icon { grid-column: 1; grid-row: 1; }
        .prescription-record-main { grid-column: 2; grid-row: 1; }
        .prescription-record-details {
            grid-column: 2 / 4;
            grid-row: 2;
        }

        .prescription-record > .prescription-add-button { grid-column: 3; grid-row: 1; }
    }

    @media (max-width: 767.98px) {
        .prescription-page-heading {
            min-height: 0;
            flex-direction: column;
            align-items: flex-start;
            padding: 24px 20px;
        }

        .prescription-page-heading::after {
            right: -135px;
        }

        .prescription-page #bons-sans-prescription .prescription-heading {
            align-items: flex-start;
        }

        .prescription-page .prescription-heading-actions {
            flex-wrap: wrap;
        }

        .prescription-record {
            grid-template-columns: 42px minmax(0, 1fr);
            gap: 12px;
            padding: 13px;
        }

        .prescription-record-icon {
            grid-column: 1;
            grid-row: 1;
            width: 42px;
            height: 42px;
        }

        .prescription-record-main { grid-column: 2; grid-row: 1; }
        .prescription-record-details {
            grid-column: 1 / -1;
            grid-row: 2;
            padding: 11px 0 0;
            border-top: 1px solid #edf2f5;
        }

        .prescription-page .prescription-add-button {
            grid-column: 1 / -1;
            grid-row: 3;
            width: 100%;
        }

        .prescription-page #recherche-manuelle-bon .form-group-modern {
            align-items: stretch;
        }
    }

    .prescription-search-modal .modal-content {
        overflow: hidden;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, 0.24);
    }

    .prescription-search-modal .modal-header {
        padding: 18px 24px;
        border-bottom: 1px solid #e8eef3;
        background: #f8fbfd;
    }

    .prescription-search-modal .modal-title {
        color: #17324d;
        font-size: 1.05rem;
        font-weight: 750;
    }

    .prescription-search-modal .modal-body {
        min-height: 220px;
        padding: 20px;
    }

    .prescription-step-modal .modal-body {
        max-height: calc(100vh - 190px);
        overflow-y: auto;
    }

    #modalPrescriptionBon .modal-dialog {
        max-width: 920px;
    }

    #modalPrescriptionBon .modal-header {
        position: relative;
        display: block;
        padding: 24px 30px 18px;
        border-bottom: 1px solid #e5edf3;
        background: linear-gradient(120deg, #f1f8fc 0%, #ffffff 68%, #eef7f7 100%);
    }

    .prescription-info-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-right: 42px;
    }

    .prescription-info-heading-icon {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        place-items: center;
        border-radius: 15px;
        background: #e4f0f6;
        color: #173b57;
        font-size: 1.45rem;
    }

    .prescription-info-eyebrow {
        display: block;
        margin-bottom: 4px;
        color: #60798b;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    #modalPrescriptionBon .modal-title {
        margin: 0;
        color: #17324d;
        font-size: 1.25rem;
        font-weight: 750;
    }

    .prescription-info-description {
        margin: 5px 0 0;
        color: #617587;
        font-size: 0.9rem;
    }

    .prescription-modal-progress {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-top: 20px;
        color: #7890a0;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .prescription-modal-progress-step {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .prescription-modal-progress-step span {
        display: grid;
        width: 25px;
        height: 25px;
        place-items: center;
        border-radius: 50%;
        background: #e9eff3;
        color: #60798b;
        font-size: 0.7rem;
    }

    .prescription-modal-progress-step.is-current {
        color: #173b57;
    }

    .prescription-modal-progress-step.is-current span {
        background: #173b57;
        color: #fff;
    }

    .prescription-modal-progress-step.is-complete {
        color: #197451;
    }

    .prescription-modal-progress-step.is-complete span {
        background: #e3f3eb;
        color: #197451;
    }

    .prescription-modal-progress-line {
        width: 52px;
        height: 1px;
        background: #d7e2e9;
    }

    .prescription-modal-progress-line.is-complete {
        background: #8bc7a8;
    }

    #modalPrescriptionBon .btn-close {
        position: absolute;
        top: 24px;
        right: 26px;
    }

    #modalPrescriptionBon .modal-body {
        min-height: 0;
        padding: 24px 30px;
        background: #f6f9fb;
    }

    #modalPrescriptionBon .prescription-update-shell .modern-card {
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    #modalPrescriptionBon .prescription-update-shell #section_presta_a_gestion_simple {
        padding: 0;
    }

    #modalPrescriptionBon .prescription-update-shell #bloc {
        grid-template-columns: minmax(0, 1fr);
        gap: 0;
    }

    #modalPrescriptionBon .prescription-update-shell #section_medecin_affection {
        grid-column: 1;
        margin: 0 0 16px;
        padding: 0 0 13px;
        border-bottom: 1px solid #e3ebf0;
        border-radius: 0;
        background: transparent;
        color: #243e52;
        font-size: 1rem;
    }

    #modalPrescriptionBon .prescription-update-shell #infos_recu {
        grid-column: 1;
        margin: 2px 0 0;
        padding: 18px;
        border: 1px solid #e0e9ef;
        border-radius: 16px;
        background: #fff;
    }

    #modalPrescriptionBon .prescription-update-shell #infos_recu .form-group-modern {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    #modalPrescriptionBon .prescription-update-shell #infos_recu label {
        color: #344c5f;
        font-size: 0.84rem;
        font-weight: 700;
    }

    #modalPrescriptionBon .prescription-update-shell #infos_recu .form-control {
        min-height: 48px;
        border: 1px solid #dce6ec;
        border-radius: 11px;
        background: #fff;
        box-shadow: none;
    }

    #modalPrescriptionBon .prescription-update-shell #section_medecin_affection .select2-container {
        width: 100% !important;
    }

    #modalPrescriptionBon .prescription-update-shell #section_medecin_affection .select2-selection--single,
    #modalPrescriptionBon .prescription-update-shell #section_medecin_affection .select2-selection--multiple,
    #modalPrescriptionBon .prescription-update-shell #infos_recu .form-control {
        min-height: 50px;
        height: 50px;
        border: 1px solid #dce6ec;
        border-radius: 11px;
        background: #fff;
        box-shadow: none;
    }

    #modalPrescriptionBon .prescription-update-shell #section_medecin_affection .select2-selection--single .select2-selection__rendered {
        line-height: 48px;
        padding-right: 38px;
        padding-left: 14px;
    }

    #modalPrescriptionBon .prescription-update-shell #section_medecin_affection .select2-selection--single .select2-selection__arrow {
        height: 48px;
        right: 8px;
    }

    #modalPrescriptionBon .prescription-update-shell #section_medecin_affection .select2-selection--multiple {
        display: flex;
        align-items: center;
        overflow-y: auto;
    }

    #modalPrescriptionBon .prescription-update-shell #section_medecin_affection .select2-selection--multiple .select2-selection__rendered {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 3px;
        padding: 5px 10px;
    }

    #modalPrescriptionBon .prescription-update-shell #ticketmoderateur[readonly] {
        background: #f0f6f8;
        color: #173b57;
        font-weight: 750;
    }

    #modalPrescriptionBon .prescription-update-shell #ticketmoderateur-aide {
        color: #748897;
        font-size: 0.75rem;
    }

    #modalPrescriptionBon .modal-footer {
        padding: 16px 30px 22px;
        border-top: 1px solid #e5edf3;
        background: #fff;
    }

    #modalPrescriptionBon .modal-footer .btn {
        min-height: 44px;
        padding: 10px 18px;
        border-radius: 11px;
        font-weight: 700;
    }

    @media (max-width: 767.98px) {
        #modalPrescriptionBon .modal-header {
            padding: 20px 18px 16px;
        }

        #modalPrescriptionBon .modal-body {
            padding: 18px;
        }

        #modalPrescriptionBon .modal-footer {
            padding: 14px 18px 18px;
        }

        .prescription-info-heading-icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .prescription-info-description {
            font-size: 0.82rem;
        }

        .prescription-modal-progress {
            gap: 7px;
            font-size: 0.7rem;
        }

        .prescription-modal-progress-line {
            width: 24px;
        }

        #modalPrescriptionBon .prescription-update-shell #infos_recu {
            padding: 14px;
        }
    }

    #modalPrescriptionMedicaments .modal-dialog {
        max-width: 1040px;
    }

    #modalPrescriptionMedicaments .modal-header {
        position: relative;
        display: block;
        padding: 24px 30px 18px;
        border-bottom: 1px solid #e5edf3;
        background: linear-gradient(120deg, #f1f8fc 0%, #ffffff 68%, #eef7f7 100%);
    }

    #modalPrescriptionMedicaments .modal-title {
        margin: 0;
        color: #17324d;
        font-size: 1.25rem;
        font-weight: 750;
    }

    #modalPrescriptionMedicaments .modal-body {
        min-height: 0;
        max-height: calc(100vh - 190px);
        padding: 22px 26px 26px;
        overflow-y: auto;
        background: #f6f9fb;
    }

    #modalPrescriptionMedicaments .btn-close {
        position: absolute;
        top: 24px;
        right: 26px;
    }

    #modalPrescriptionMedicaments .prescription-update-shell .modern-card {
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #section_presta_a_gestion_simple {
        padding: 0;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #bloc {
        display: block;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #prescriptionMedicationHeading {
        margin: 0 0 14px;
        padding: 0 0 12px;
        border-bottom: 1px solid #e3ebf0;
        border-radius: 0;
        background: transparent;
        color: #243e52;
        font-size: 1rem;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #prescription_medecin {
        display: block;
        margin: 0;
        padding: 14px;
        border: 1px solid #e0e9ef;
        border-radius: 16px;
        background: #fff;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #prescription_medecin .mb-3 {
        margin: 0 !important;
        overflow: visible;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table {
        width: 100%;
        min-width: 0;
        table-layout: fixed;
        border-spacing: 0 9px;
    }

    #modalPrescriptionMedicaments .prescription-medication-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
    }

    #modalPrescriptionMedicaments .prescription-medication-limit {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #708293;
        font-size: 0.82rem;
        font-weight: 600;
    }

    #modalPrescriptionMedicaments .prescription-medication-limit i {
        color: #1d78a9;
        font-size: 1rem;
    }

    #modalPrescriptionMedicaments .btn-add-medicament {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 0 15px;
        border: 1px solid #cfe2ed;
        border-radius: 10px;
        background: #f1f7fb;
        color: #155d87;
        font-size: 0.88rem;
        font-weight: 700;
        transition: background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    #modalPrescriptionMedicaments .btn-add-medicament:hover {
        transform: translateY(-1px);
        border-color: #1d78a9;
        background: #e8f3f8;
        box-shadow: 0 5px 12px rgba(29, 120, 169, 0.1);
    }

    #modalPrescriptionMedicaments .btn-add-medicament:focus-visible {
        outline: 3px solid rgba(29, 120, 169, 0.16);
        outline-offset: 2px;
    }

    #modalPrescriptionMedicaments #message_limite_medicaments {
        border: 1px solid #f1d8a6;
        border-radius: 10px;
        background: #fffaf0;
        color: #805b16;
        font-size: 0.88rem;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table thead th {
        padding: 14px 16px;
        background: linear-gradient(110deg, #173b57, #236477);
        font-size: 0.78rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table tbody tr {
        background: #f8fbfc;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table tbody td {
        padding: 12px 14px;
        border-color: #e5edf1;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table tbody td:first-child {
        color: #557083;
        font-weight: 750;
        text-align: center;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table select.form-select-modern {
        min-height: 48px;
        border: 1px solid #dce6ec;
        border-radius: 10px;
        background-color: #fff;
        box-shadow: none;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table .select2-container {
        width: 100% !important;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table .select2-selection--single {
        min-height: 48px;
        border: 1px solid #dce6ec !important;
        border-radius: 10px;
        background: #fff;
        box-shadow: none;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table .select2-container--focus .select2-selection--single {
        border-color: #1d78a9 !important;
        box-shadow: 0 0 0 3px rgba(29, 120, 169, 0.1) !important;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table .select2-selection--single .select2-selection__rendered {
        line-height: 46px;
        padding-left: 13px;
        color: #344c5f;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table .select2-selection--single .select2-selection__arrow {
        height: 46px;
        right: 8px;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #section_save {
        position: sticky;
        bottom: -26px;
        z-index: 3;
        margin: 16px -26px -26px !important;
        padding: 12px 26px 18px;
        border: 0;
        border-top: 1px solid #e5edf3;
        border-radius: 0;
        background: rgba(255, 255, 255, 0.97);
        box-shadow: 0 -8px 20px rgba(23, 50, 77, 0.06);
        backdrop-filter: blur(8px);
    }

    #modalPrescriptionMedicaments .prescription-update-shell #section_save .card-body {
        padding: 0;
    }

    #modalPrescriptionMedicaments .prescription-update-shell #id_btn_maj_code_affection button {
        min-width: 220px;
        min-height: 48px;
    }

    @media (max-width: 767.98px) {
        #modalPrescriptionMedicaments .modal-header {
            padding: 20px 18px 16px;
        }

        #modalPrescriptionMedicaments .modal-body {
            padding: 18px 14px 22px;
        }

        #modalPrescriptionMedicaments .prescription-update-shell #prescription_medecin {
            padding: 8px;
        }

        #modalPrescriptionMedicaments .prescription-medication-actions {
            align-items: stretch;
            flex-direction: column-reverse;
        }

        #modalPrescriptionMedicaments .prescription-medication-limit {
            justify-content: center;
        }

        #modalPrescriptionMedicaments .btn-add-medicament {
            width: 100%;
        }

        #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table thead th {
            padding: 12px 8px;
        }

        #modalPrescriptionMedicaments .prescription-update-shell #produits_info_table tbody td {
            padding: 10px 7px;
        }

        #modalPrescriptionMedicaments .prescription-update-shell #section_save {
            bottom: -22px;
            margin: 14px -14px -22px !important;
            padding: 12px 14px 16px;
        }

        #modalPrescriptionMedicaments .prescription-update-shell #id_btn_maj_code_affection button {
            width: 100%;
        }
    }

    .prescription-step-modal .prescription-update-hero,
    .prescription-step-modal .prescription-guarantee-card,
    .prescription-step-modal .prescription-update-workspace > .col-xl-3 {
        display: none !important;
    }

    .prescription-step-modal .prescription-update-shell {
        max-width: none;
        margin: 0;
        padding: 0;
    }

    .prescription-step-modal .prescription-update-workspace {
        display: block;
        margin: 0;
    }

    .prescription-step-modal .prescription-update-workspace > .col-xl-9 {
        width: 100%;
        max-width: none;
        flex: 0 0 100%;
        padding: 0;
    }

    .prescription-step-modal .prescription-update-workspace > .col-xl-9 > .card {
        margin: 0 !important;
    }

    .prescription-step-modal .modern-card:hover {
        transform: none;
    }

    .prescription-step-modal .modal-footer {
        gap: 10px;
        border-top: 1px solid #e8eef3;
        background: #fff;
    }

    .prescription-search-loading {
        min-height: 180px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        color: #526579;
        text-align: center;
    }

    .prescription-search-spinner {
        width: 42px;
        height: 42px;
        border: 4px solid #dceaf2;
        border-top-color: #1683b5;
        border-radius: 50%;
        animation: spin 0.75s linear infinite;
    }

    .prescription-search-loading strong {
        color: #17324d;
        font-size: 1rem;
    }

    .prescription-search-loading span {
        font-size: 0.9rem;
    }

    @media (max-width: 767.98px) {
        .prescription-search-modal .modal-dialog {
            margin: 0.5rem;
        }

        .prescription-search-modal .modal-body {
            padding: 12px;
        }
    }

    .prescription-page-heading {
        position: relative;
        min-height: 170px;
        margin-bottom: 24px;
        padding: 28px clamp(22px, 4vw, 42px);
        border: 0;
        border-radius: 20px;
        background: linear-gradient(118deg, #124d72 0%, #176b97 58%, #278bb4 100%);
        box-shadow: 0 16px 34px rgba(21, 93, 135, 0.18);
    }

    .prescription-page-heading::after {
        right: 12%;
        border-color: rgba(255, 255, 255, 0.13);
        box-shadow: 0 0 0 28px rgba(255, 255, 255, 0.035), 0 0 0 62px rgba(255, 255, 255, 0.025);
    }

    .prescription-page .prescription-page-eyebrow { color: #bce2f3; }
    .prescription-page .prescription-page-title { color: #ffffff; }
    .prescription-page .prescription-page-copy { color: rgba(255, 255, 255, 0.77); }

    .prescription-page .prescription-home-button {
        border-color: rgba(255, 255, 255, 0.28);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        backdrop-filter: blur(8px);
    }

    .prescription-page .prescription-home-button:hover {
        border-color: rgba(255, 255, 255, 0.52);
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }

    .prescription-page #bons-sans-prescription {
        padding: 22px;
        border: 1px solid #e6e8ec;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(31, 37, 46, 0.055);
    }

    .prescription-page #bons-sans-prescription:hover {
        border: 1px solid #e6e8ec;
        box-shadow: 0 10px 28px rgba(31, 37, 46, 0.055);
    }

    .prescription-page #bons-sans-prescription .prescription-heading {
        align-items: center;
        margin: 0 0 20px;
        padding: 0 0 17px;
        border-bottom: 1px solid #eceef1;
    }

    .prescription-page #bons-sans-prescription .prescription-heading-title {
        color: #282e38;
        font-size: 1.15rem;
    }

    .prescription-page .prescription-heading-copy { color: #747d89; }

    .prescription-page .prescription-heading-actions {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .prescription-page .prescription-count {
        min-height: 38px;
        padding: 0 12px;
        border-color: #cfe2ed;
        border-radius: 999px;
        background: #e7f2f8;
        color: #155d87;
    }

    .prescription-page .prescription-count i { color: #1d78a9; }

    .prescription-page .prescription-mode-button {
        min-height: 38px;
        padding: 0 12px;
        border-color: #e1e4e9;
        border-radius: 9px;
        background: #ffffff;
        color: #46505e;
    }

    .prescription-page .prescription-mode-button:hover,
    .prescription-page .prescription-mode-button.is-active {
        border-color: #b7d5e5;
        background: #edf6fb;
        color: #155d87;
    }

    .prescription-record-list {
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 14px;
    }

    .prescription-record {
        grid-template-columns: 46px minmax(0, 1fr);
        grid-template-areas:
            "icon main"
            "details details"
            "action action";
        grid-template-rows: auto 1fr auto;
        gap: 12px 14px;
        min-height: 218px;
        padding: 17px;
        border: 1px solid #e6e8ec;
        border-top: 3px solid #1d78a9;
        border-radius: 14px;
        background: linear-gradient(150deg, #ffffff, #fffdfd);
        box-shadow: 0 5px 16px rgba(31, 37, 46, 0.035);
    }

    .prescription-record:hover {
        transform: translateY(-2px);
        border-color: #cfe2ed;
        border-top-color: #155d87;
        box-shadow: 0 12px 24px rgba(21, 93, 135, 0.09);
    }

    .prescription-record-icon {
        grid-area: icon;
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #e8f3f8;
        color: #1d78a9;
        font-size: 1.15rem;
    }

    .prescription-record-main {
        grid-area: main;
        align-self: center;
        gap: 5px 9px;
    }

    .prescription-record-label,
    .prescription-record-details { min-width: 0; }

    .prescription-record-label { color: #848b96; }

    .prescription-record-number {
        color: #282e38;
        font-size: 1rem;
    }

    .prescription-record-details {
        grid-area: details;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        padding: 13px 0 0;
        border-top: 1px solid #eceef1;
    }

    .prescription-record-detail {
        min-width: 0;
        padding: 10px 11px;
        border: 1px solid #eceef1;
        border-radius: 10px;
        background: #fbfbfc;
    }

    .prescription-record-detail span {
        color: #7e8793;
        font-size: 0.63rem;
    }

    .prescription-record-detail strong {
        color: #333b47;
        font-size: 0.78rem;
    }

    .prescription-page .prescription-add-button {
        grid-area: action;
        justify-self: stretch;
        min-height: 42px;
        padding: 0 13px;
        border: 1px solid #1d78a9;
        border-radius: 10px;
        background: linear-gradient(135deg, #1d78a9, #155d87);
        box-shadow: 0 5px 12px rgba(21, 93, 135, 0.14);
        color: #ffffff;
    }

    .prescription-page .prescription-add-button:hover {
        transform: translateY(-1px);
        border-color: #104c70;
        background: linear-gradient(135deg, #176b97, #104c70);
        box-shadow: 0 8px 16px rgba(21, 93, 135, 0.2);
        color: #ffffff;
    }

    .prescription-page #recherche-manuelle-bon {
        border: 1px solid #e6e8ec;
        border-top: 4px solid #1d78a9;
        border-radius: 16px;
        background: #ffffff;
    }

    .prescription-page #recherche-manuelle-bon .prescription-heading {
        padding-bottom: 16px;
        border-bottom: 1px solid #eceef1;
    }

    .prescription-page .prescription-empty {
        border-color: #e2e5e9;
        background: #fafbfc;
    }

    .prescription-search-modal .modal-header {
        border-color: #f0d7d8;
        background: #fff6f6;
    }

    .prescription-search-modal .modal-title,
    .prescription-search-loading strong { color: #303844; }

    .prescription-search-spinner {
        border-color: #f1d8d9;
        border-top-color: #1d78a9;
    }

    @media (max-width: 767.98px) {
        .prescription-page-heading {
            min-height: 0;
            align-items: flex-start;
            padding: 24px 20px;
        }

        .prescription-page #bons-sans-prescription { padding: 16px; }

        .prescription-page #bons-sans-prescription .prescription-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .prescription-page .prescription-heading-actions {
            width: 100%;
            flex-wrap: wrap;
        }

        .prescription-record-list { grid-template-columns: 1fr; }
        .prescription-record {
            grid-template-columns: 42px minmax(0, 1fr);
            min-height: 0;
            padding: 14px;
        }

        .prescription-record-icon { width: 42px; height: 42px; }
        .prescription-record-details { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .prescription-page .prescription-add-button { width: 100%; }
    }

    @media (max-width: 480px) {
        .prescription-record-details { grid-template-columns: 1fr; }
        .prescription-page .prescription-count { white-space: normal; }
    }

    .prescription-workspace {
        display: grid;
        grid-template-columns: minmax(0, 1.75fr) minmax(250px, 0.75fr);
        align-items: start;
        gap: 20px;
    }

    .prescription-workflow-main { min-width: 0; }

    .prescription-page .prescription-workflow-main > .modern-card {
        margin-bottom: 0;
        padding: 21px;
        border: 1px solid #e6e8ec;
        border-radius: 17px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(31, 37, 46, 0.055);
    }

    .prescription-page #bons-sans-prescription .prescription-heading {
        align-items: flex-start;
        margin-bottom: 17px;
        padding-bottom: 16px;
    }

    .prescription-page #bons-sans-prescription .prescription-heading-title {
        font-size: 1.05rem;
    }

    .prescription-record-list {
        display: flex;
        flex-direction: column;
        gap: 0;
        border-top: 1px solid #eceef1;
    }

    .prescription-record {
        display: grid;
        grid-template-columns: 42px minmax(150px, 0.9fr) minmax(185px, 1.1fr) auto;
        grid-template-areas: "icon main details action";
        grid-template-rows: auto;
        align-items: center;
        gap: 14px;
        min-height: 0;
        padding: 14px 6px;
        border: 0;
        border-bottom: 1px solid #eceef1;
        border-radius: 0;
        background: #ffffff;
        box-shadow: none;
        transition: background-color 0.16s ease;
    }

    .prescription-record:hover {
        transform: none;
        border-color: #eceef1;
        background: #f2f8fb;
        box-shadow: none;
    }

    .prescription-record-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #e8f3f8;
        color: #1d78a9;
    }

    .prescription-record-main {
        align-self: center;
        gap: 4px 7px;
    }

    .prescription-record-label { font-size: 0.61rem; }
    .prescription-record-number { font-size: 0.85rem; }
    .prescription-page .prescription-pending { font-size: 0.66rem; }

    .prescription-record-details {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
        padding: 0;
        border: 0;
    }

    .prescription-record-detail {
        padding: 0;
        border: 0;
        background: transparent;
    }

    .prescription-record-detail span { font-size: 0.58rem; }
    .prescription-record-detail strong { font-size: 0.72rem; }

    .prescription-page .prescription-add-button {
        justify-self: end;
        min-height: 38px;
        padding: 0 11px;
        border-radius: 9px;
        font-size: 0.73rem;
        box-shadow: none;
        white-space: nowrap;
    }

    .prescription-page .prescription-add-button:hover {
        transform: none;
        box-shadow: none;
    }

    .prescription-guide {
        position: sticky;
        top: 20px;
        overflow: hidden;
        padding: 23px;
        border: 1px solid #3b3336;
        border-radius: 17px;
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.32), transparent 34%),
            linear-gradient(145deg, #242831, #3b292d);
        color: #ffffff;
    }

    .prescription-guide-icon {
        display: grid;
        width: 42px;
        height: 42px;
        margin-bottom: 20px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.17);
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.1);
        color: #bce2f3;
        font-size: 1.15rem;
    }

    .prescription-guide-eyebrow {
        display: block;
        margin-bottom: 7px;
        color: #bce2f3;
        font-size: 0.65rem;
        font-weight: 750;
        letter-spacing: 0.11em;
        text-transform: uppercase;
    }

    .prescription-guide h2 {
        margin: 0;
        color: #ffffff;
        font-size: 1.05rem;
        font-weight: 750;
    }

    .prescription-guide-copy {
        margin: 8px 0 20px;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.78rem;
        line-height: 1.6;
    }

    .prescription-guide-steps {
        display: grid;
        gap: 13px;
        margin: 0;
        padding: 0;
        list-style: none;
        counter-reset: prescription-step;
    }

    .prescription-guide-steps li {
        display: grid;
        grid-template-columns: 27px minmax(0, 1fr);
        align-items: start;
        gap: 10px;
        color: rgba(255, 255, 255, 0.88);
        font-size: 0.75rem;
        line-height: 1.5;
        counter-increment: prescription-step;
    }

    .prescription-guide-steps li::before {
        display: grid;
        width: 27px;
        height: 27px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.08);
        color: #bce2f3;
        content: counter(prescription-step, decimal-leading-zero);
        font-size: 0.62rem;
        font-weight: 750;
    }

    .prescription-guide-tip {
        margin: 20px 0 0;
        padding: 12px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.07);
        color: rgba(255, 255, 255, 0.76);
        font-size: 0.7rem;
        line-height: 1.55;
    }

    .prescription-page #recherche-manuelle-bon {
        margin-top: 0;
        border-top-width: 3px;
    }

    @media (max-width: 1199.98px) {
        .prescription-workspace {
            grid-template-columns: minmax(0, 1fr) 270px;
            gap: 15px;
        }

        .prescription-record {
            grid-template-columns: 40px minmax(125px, 0.85fr) minmax(145px, 1.15fr);
            grid-template-areas:
                "icon main action"
                "details details details";
            gap: 10px 12px;
        }

        .prescription-record-details {
            padding: 10px 0 0 52px;
            border-top: 1px solid #eceef1;
        }
    }

    @media (max-width: 850px) {
        .prescription-workspace { grid-template-columns: 1fr; }
        .prescription-guide { position: static; }
        .prescription-guide-steps { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 767.98px) {
        .prescription-page .prescription-workflow-main > .modern-card { padding: 16px; }
        .prescription-record {
            grid-template-columns: 40px minmax(0, 1fr) auto;
            grid-template-areas:
                "icon main action"
                "details details details";
            gap: 10px;
        }

        .prescription-record-details {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            padding: 10px 0 0;
        }

        .prescription-guide-steps { grid-template-columns: 1fr; }
    }

    @media (max-width: 520px) {
        .prescription-page .prescription-workflow-main > .modern-card { padding: 13px; }
        .prescription-record {
            grid-template-columns: 36px minmax(0, 1fr);
            grid-template-areas:
                "icon main"
                "details details"
                "action action";
            padding: 13px 2px;
        }

        .prescription-record-icon { width: 36px; height: 36px; }
        .prescription-record-details { grid-template-columns: 1fr; padding-left: 46px; }
        .prescription-page .prescription-add-button { justify-self: stretch; width: 100%; }
    }

    .prescription-page .prescription-page-heading {
        min-height: 0;
        margin-bottom: 22px;
        padding: 24px 28px;
        border: 1px solid #d5e7f0;
        border-left: 5px solid #1d78a9;
        border-radius: 12px;
        background: #f3f8fb;
        box-shadow: none;
    }

    .prescription-page .prescription-page-heading::after {
        display: none;
    }

    .prescription-page .prescription-page-eyebrow {
        margin-bottom: 5px;
        color: #155d87;
        letter-spacing: 0.1em;
    }

    .prescription-page .prescription-page-title {
        color: #203d50;
        font-size: clamp(1.55rem, 3vw, 2rem);
        letter-spacing: -0.025em;
    }

    .prescription-page .prescription-page-copy {
        color: #587386;
        font-size: 0.88rem;
    }

    .prescription-page .prescription-home-button {
        border-color: #b7d5e5;
        background: #fff;
        color: #155d87;
    }

    .prescription-page .prescription-home-button:hover {
        border-color: #1d78a9;
        background: #e8f3f8;
        color: #104c70;
    }

    .prescription-page #bons-sans-prescription {
        padding: 22px;
        border: 1px solid #dce8ee;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 26px rgba(29, 57, 78, 0.055);
    }

    .prescription-page #bons-sans-prescription:hover {
        border-color: #cbdde8;
        box-shadow: 0 8px 26px rgba(29, 57, 78, 0.07);
    }

    .prescription-page #bons-sans-prescription .prescription-heading {
        align-items: flex-end;
        margin: 0 0 17px;
        padding: 0 0 16px;
        border-bottom: 1px solid #e6eef3;
    }

    .prescription-queue-eyebrow {
        display: block;
        margin-bottom: 5px;
        color: #1d78a9;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .prescription-page #bons-sans-prescription .prescription-heading-title {
        color: #203d50;
        font-size: 1.15rem;
    }

    .prescription-page .prescription-heading-copy {
        color: #668093;
        font-size: 0.82rem;
    }

    .prescription-page .prescription-count {
        border-color: #cfe2ed;
        background: #edf6fb;
        color: #155d87;
    }

    .prescription-page .prescription-count i {
        color: #1d78a9;
    }

    .prescription-page .prescription-mode-button {
        border-color: #cbdde8;
        background: #fff;
        color: #426277;
    }

    .prescription-page .prescription-mode-button:hover,
    .prescription-page .prescription-mode-button.is-active {
        border-color: #b7d5e5;
        background: #edf6fb;
        color: #155d87;
    }

    .prescription-record-columns {
        display: grid;
        grid-template-columns: minmax(150px, 0.9fr) minmax(250px, 1.15fr) auto;
        align-items: center;
        gap: 14px;
        margin: 0 0 2px;
        padding: 11px 14px 11px 56px;
        border-radius: 8px;
        background: #f3f8fb;
        color: #668093;
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .prescription-record-list {
        display: flex;
        flex-direction: column;
        gap: 0;
        border-top: 1px solid #e6eef3;
    }

    .prescription-record {
        display: grid;
        grid-template-columns: 42px minmax(150px, 0.9fr) minmax(250px, 1.15fr) auto;
        grid-template-areas: "icon main details action";
        align-items: center;
        gap: 14px;
        min-height: 0;
        padding: 14px;
        border: 0;
        border-bottom: 1px solid #e6eef3;
        border-radius: 0;
        background: #fff;
        box-shadow: none;
        transition: background-color 0.16s ease;
    }

    .prescription-record:hover {
        transform: none;
        border-color: #e6eef3;
        background: #f7fbfd;
        box-shadow: none;
    }

    .prescription-record-icon {
        grid-area: icon;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #e8f3f8;
        color: #1d78a9;
    }

    .prescription-record-main {
        grid-area: main;
        align-self: center;
        gap: 4px 8px;
    }

    .prescription-record-label {
        color: #668093;
        font-size: 0.62rem;
    }

    .prescription-record-number {
        color: #203d50;
        font-size: 0.9rem;
    }

    .prescription-record-details {
        grid-area: details;
        grid-template-columns: minmax(110px, 0.75fr) minmax(0, 1.25fr);
        gap: 12px;
        padding: 0;
        border: 0;
    }

    .prescription-record-detail {
        padding: 0;
        border: 0;
        background: transparent;
    }

    .prescription-record-detail span {
        color: #668093;
        font-size: 0.61rem;
    }

    .prescription-record-detail strong {
        color: #405d70;
        font-size: 0.77rem;
    }

    .prescription-page .prescription-add-button {
        grid-area: action;
        justify-self: end;
        min-height: 39px;
        border-color: #1d78a9;
        border-radius: 8px;
        background: #1d78a9;
        box-shadow: none;
        font-size: 0.76rem;
        white-space: nowrap;
    }

    .prescription-page .prescription-add-button:hover {
        border-color: #155d87;
        background: #155d87;
        box-shadow: none;
    }

    .prescription-page #recherche-manuelle-bon {
        margin-top: 0;
        padding: 22px;
        border: 1px solid #d5e7f0;
        border-left: 5px solid #1d78a9;
        border-radius: 14px;
        background: #f7fafc;
        box-shadow: 0 8px 26px rgba(29, 57, 78, 0.055);
    }

    .prescription-page #recherche-manuelle-bon .prescription-heading {
        align-items: center;
        padding-bottom: 16px;
        border-bottom: 1px solid #e2edf3;
    }

    .prescription-page #recherche-manuelle-bon .form-group-modern {
        align-items: flex-end;
        gap: 12px;
    }

    .prescription-page #recherche-manuelle-bon .form-group-item {
        min-width: 0;
    }

    .prescription-page .input-modern:focus {
        border-color: #1d78a9;
        box-shadow: 0 0 0 3px rgba(29, 120, 169, 0.12);
    }

    .prescription-search-modal .modal-header {
        border-color: #dce8ee;
        background: #f3f8fb;
    }

    .prescription-search-spinner {
        border-color: #dceaf2;
        border-top-color: #1d78a9;
    }

    #modalPrescriptionMedicaments .btn-add-medicament {
        border-color: #cfe2ed;
        background: #f1f7fb;
        color: #155d87;
    }

    #modalPrescriptionMedicaments .btn-add-medicament:hover {
        border-color: #1d78a9;
        background: #e8f3f8;
    }

    #modalPrescriptionMedicaments .btn-add-medicament:focus-visible {
        outline-color: rgba(29, 120, 169, 0.16);
    }

    @media (max-width: 991.98px) {
        .prescription-record-columns {
            display: none;
        }

        .prescription-record {
            grid-template-columns: 40px minmax(0, 1fr) auto;
            grid-template-areas:
                "icon main action"
                "details details details";
            gap: 10px 12px;
        }

        .prescription-record-details {
            padding: 10px 0 0;
            border-top: 1px solid #edf2f5;
        }
    }

    @media (max-width: 767.98px) {
        .prescription-page .prescription-page-heading {
            align-items: flex-start;
            padding: 20px;
        }

        .prescription-page #bons-sans-prescription,
        .prescription-page #recherche-manuelle-bon {
            padding: 16px;
        }

        .prescription-page #bons-sans-prescription .prescription-heading,
        .prescription-page #recherche-manuelle-bon .prescription-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .prescription-page .prescription-heading-actions {
            width: 100%;
            flex-wrap: wrap;
        }

        .prescription-record-details {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .prescription-page .prescription-add-button {
            width: auto;
        }
    }

    @media (max-width: 520px) {
        .prescription-page .prescription-page-heading {
            padding: 18px 16px;
        }

        .prescription-page #bons-sans-prescription,
        .prescription-page #recherche-manuelle-bon {
            padding: 13px;
        }

        .prescription-record {
            grid-template-columns: 36px minmax(0, 1fr);
            grid-template-areas:
                "icon main"
                "details details"
                "action action";
            padding: 13px 2px;
        }

        .prescription-record-icon {
            width: 36px;
            height: 36px;
        }

        .prescription-record-details {
            grid-template-columns: 1fr;
            padding-left: 46px;
        }

        .prescription-page .prescription-add-button {
            justify-self: stretch;
            width: 100%;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y prescription-page">
    <!--<div class="alert-modern">-->
    <!--    <div class="alert-modern-title">-->
    <!--        <i class='ti ti-alert-circle' style="font-size: 1.8rem;"></i>-->
    <!--        NOTE RELATIVE AUX CODES AFFECTIONS-->
    <!--    </div>-->
    <!--    <div class="alert-modern-content">-->
    <!--        <i class='ti ti-info-circle' style="margin-right: 0.5rem;"></i>-->
    <!--        Nous vous prions de bien vouloir renseigner correctement le(s) code(s) affections des bons de consultations avant de permettre aux patients de se rendre à la pharmacie.-->
    <!--    </div>-->
    <!--</div>-->


    <input type="hidden" id="action_verification_bon_prescription" value="{{('verification_bon_prescription')}}">
    <div class="modern-card prescription-card" id="bons-sans-prescription">
        <div class="prescription-heading">
            <div>
                <span class="prescription-queue-eyebrow">File de traitement</span>
                <h2 class="prescription-heading-title">Bons à compléter</h2>
                <p class="prescription-heading-copy">Consultez les dossiers en attente ou recherchez un bon précis.</p>
            </div>
            <div class="prescription-heading-actions">
                <span class="prescription-count">
                    <i class="ti ti-clipboard-list"></i>
                    {{ $bons_sans_prescription->count() }} bon(s) en attente
                </span>
                <button type="button" class="prescription-mode-button" onclick="changerModePrescription('manuel')">
                    <i class="ti ti-search"></i><span>Rechercher un bon</span>
                </button>
            </div>
        </div>
        @if($bons_sans_prescription->isEmpty())
            <div class="prescription-empty" role="status">
                <span class="prescription-empty-icon"><i class="ti ti-circle-check"></i></span>
                <h2 class="prescription-empty-title">Tout est à jour</h2>
                <p class="prescription-empty-copy">Aucun bon ne nécessite de prescription pour aujourd’hui.</p>
            </div>
        @else
            <div class="prescription-record-columns" aria-hidden="true">
                <span>Bon et statut</span>
                <span>Détails du dossier</span>
                <span>Action</span>
            </div>
            <div class="prescription-record-list">
                @foreach($bons_sans_prescription as $bon)
                    <article class="prescription-record">
                        <span class="prescription-record-icon"><i class="ti ti-receipt" aria-hidden="true"></i></span>
                        <div class="prescription-record-main">
                            <span class="prescription-record-label">Bon de consultation</span>
                            <strong class="prescription-record-number">{{ $bon->numbon }}</strong>
                            <span class="prescription-pending">En attente</span>
                        </div>
                        <div class="prescription-record-details">
                            <div class="prescription-record-detail">
                                <span>Date d’émission</span>
                                <strong>{{ \Carbon\Carbon::parse($bon->datebon)->format('d/m/Y H:i') }}</strong>
                            </div>
                            <div class="prescription-record-detail">
                                <span>Assuré</span>
                                <strong>{{ $bon->nomassure ?: $bon->matricule }}</strong>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="prescription-add-button"
                            data-numero-bon="{{ $bon->numbon }}"
                            onclick="ouvrirPrescriptionBon(this)">
                            <i class="ti ti-pill" aria-hidden="true"></i><span>Ajouter les médicaments</span>
                        </button>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
    <div class="modern-card" id="recherche-manuelle-bon" style="display: none;">
        <div class="prescription-heading">
            <div>
                <span class="prescription-queue-eyebrow">Accès direct au dossier</span>
                <h2 class="prescription-heading-title">Rechercher un bon</h2>
                <p class="prescription-heading-copy">Saisissez le numéro du bon à compléter.</p>
            </div>
            <button type="button" class="prescription-mode-button is-active" onclick="changerModePrescription('automatique')">
                <i class="ti ti-list"></i><span>Recherche automatique</span>
            </button>
        </div>
        <div class="form-group-modern">
            <div class="form-group-item" style="flex: 1; min-width: 250px;">
                <label for="numeroBon" class="form-label-modern">
                    <i class='ti ti-barcode'></i> Numéro du bon <span class="required">*</span>
                </label>
                <input class="input-modern" type="text" id="numeroBon" placeholder="Saisir le numéro du bon">
            </div>
            <div class="form-group-item" style="flex: 0 0 auto; min-width: auto;">
                <button type="button" onclick="startVerificationBonPrescription();" class="btn-modern-primary" id="btn_verifier_prescription">
                    <i class='ti ti-search'></i>
                    <span>Rechercher</span>
                    <span class="btn-spinner" aria-hidden="true" style="display:none;"></span>
                </button>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="result-container"></div>
<div class="modal fade prescription-search-modal prescription-step-modal" id="modalPrescriptionBon" tabindex="-1" aria-labelledby="modalPrescriptionBonTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="prescription-info-heading">
                    <span class="prescription-info-heading-icon" aria-hidden="true"><i class="ti ti-clipboard-check"></i></span>
                    <div>
                        <span class="prescription-info-eyebrow">Étape 1 sur 2</span>
                        <h2 class="modal-title" id="modalPrescriptionBonTitle">Informations du bon</h2>
                        <p class="prescription-info-description">Vérifiez les informations de la consultation avant de continuer.</p>
                    </div>
                </div>
                <div class="prescription-modal-progress" aria-label="Progression du bon">
                    <span class="prescription-modal-progress-step is-current"><span>1</span>Informations</span>
                    <span class="prescription-modal-progress-line" aria-hidden="true"></span>
                    <span class="prescription-modal-progress-step"><span>2</span>Médicaments</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body" id="modalPrescriptionBonBody" aria-live="polite">
                <div class="prescription-search-loading" role="status">
                    <span class="prescription-search-spinner" aria-hidden="true"></span>
                    <strong>Vérification en cours…</strong>
                    <span>Nous recherchons le bon et préparons les informations de prescription.</span>
                </div>
            </div>
            <div class="modal-footer" id="modalPrescriptionBonFooter" hidden>
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="continuerPrescriptionBon()">
                    Continuer vers les médicaments <i class="ti ti-arrow-right ms-1" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade prescription-search-modal prescription-step-modal" id="modalPrescriptionMedicaments" tabindex="-1" aria-labelledby="modalPrescriptionMedicamentsTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="prescription-info-heading">
                    <span class="prescription-info-heading-icon" aria-hidden="true"><i class="ti ti-pill"></i></span>
                    <div>
                        <span class="prescription-info-eyebrow">Étape 2 sur 2</span>
                        <h2 class="modal-title" id="modalPrescriptionMedicamentsTitle">Ajouter les médicaments</h2>
                        <p class="prescription-info-description">Sélectionnez au moins un médicament et indiquez sa quantité.</p>
                    </div>
                </div>
                <div class="prescription-modal-progress" aria-label="Progression du bon">
                    <span class="prescription-modal-progress-step is-complete"><span>1</span>Informations</span>
                    <span class="prescription-modal-progress-line is-complete" aria-hidden="true"></span>
                    <span class="prescription-modal-progress-step is-current" aria-current="step"><span>2</span>Médicaments</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body" id="modalPrescriptionMedicamentsBody"></div>
        </div>
    </div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
window.modeRecherchePrescription = 'automatique';
window.prescriptionBonFormShell = null;

function changerModePrescription(mode) {
    window.modeRecherchePrescription = mode;
    document.getElementById('bons-sans-prescription').style.display = mode === 'automatique' ? '' : 'none';
    document.getElementById('recherche-manuelle-bon').style.display = mode === 'manuel' ? '' : 'none';
    document.getElementById('div_retour').innerHTML = '';
}

function afficherVuePrescription(mode) {
    document.getElementById('bons-sans-prescription').style.display = mode === 'automatique' ? '' : 'none';
    document.getElementById('recherche-manuelle-bon').style.display = mode === 'manuel' ? '' : 'none';
}

function definirEtapePrescriptionBon(etape) {
    var $shell = $(window.prescriptionBonFormShell);
    if (!$shell.length) {
        return;
    }

    var afficherInformations = etape === 'informations';
    var $medecinAffection = $shell.find('#section_medecin_affection');
    $shell.find('.prescription-update-hero, .prescription-guarantee-card').hide();
    $shell.find('.prescription-update-workspace > .col-xl-3').hide();
    $medecinAffection.toggle(afficherInformations);
    $medecinAffection.next('.info-section-modern').toggle(afficherInformations);
    $shell.find('#infos_recu').toggle(afficherInformations);
    $shell.find('#prescriptionMedicationHeading, #prescriptionChoiceStep').toggle(!afficherInformations);
    $shell.find('#prescriptionChoiceStep').hide();
    $shell.find('#prescription_medecin, #section_save').toggle(!afficherInformations);
    $shell.find('#medicament_prescrit').val('oui');
    $shell.find('#bon_complementaire, #type_bon').val('0');

    if (!afficherInformations) {
        $shell.find('#id_btn_maj_code_affection button').html(
            '<i class="ti ti-check me-2" aria-hidden="true"></i>Valider le bon'
        );
    }
}

function ajouterLigneMedicament() {
    var $prochaineLigne = null;

    for (var ligne = 1; ligne <= 3; ligne++) {
        var $row = $('#row_' + ligne);
        if ($row.length && $row.css('display') === 'none') {
            $prochaineLigne = $row;
            break;
        }
    }

    if (!$prochaineLigne) {
        $('#message_limite_medicaments').prop('hidden', false);
        return;
    }

    $('#message_limite_medicaments').prop('hidden', true);
    $prochaineLigne.show();
}

function preparerEtapesPrescriptionBon() {
    var $shell = $('#modalPrescriptionBonBody .prescription-update-shell').first();
    if (!$shell.length) {
        return false;
    }

    window.prescriptionBonFormShell = $shell[0];
    definirEtapePrescriptionBon('informations');
    $('#modalPrescriptionBonFooter').prop('hidden', false);
    $('#modalPrescriptionMedicamentsBody').empty();
    return true;
}

function afficherErreurEtapePrescription(message) {
    Swal.fire({
        icon: 'warning',
        title: 'Informations à compléter',
        text: message,
        confirmButtonText: 'Compris'
    });
}

function continuerPrescriptionBon() {
    var medecin = $.trim(String($('#medecin').val() || ''));
    var affections = $('#code_affection_bm').val() || [];
    var montantTexte = $.trim(String($('#ticketmoderateur').val() || ''));
    var numeroRecu = $.trim(String($('#numrecu').val() || ''));
    var montant = Number(montantTexte);

    if (!medecin) {
        afficherErreurEtapePrescription('Sélectionnez le médecin signataire du bon.');
        return;
    }
    if (!affections.length) {
        afficherErreurEtapePrescription('Sélectionnez au moins un code affection.');
        return;
    }
    if (montantTexte === '' || !Number.isFinite(montant) || montant < 0 || montant > 10000) {
        afficherErreurEtapePrescription('Le montant calculé pour la part de l’adhérent est invalide.');
        return;
    }
    if (!numeroRecu) {
        afficherErreurEtapePrescription('Saisissez le numéro du reçu de caisse.');
        return;
    }

    var firstModal = document.getElementById('modalPrescriptionBon');
    var medicationModal = document.getElementById('modalPrescriptionMedicaments');
    if (!firstModal || !medicationModal || !window.bootstrap || !window.bootstrap.Modal) {
        afficherErreurEtapePrescription('La fenêtre de prescription est indisponible. Rechargez la page puis réessayez.');
        return;
    }

    definirEtapePrescriptionBon('medicaments');
    $('#modalPrescriptionBonFooter').prop('hidden', true);
    $('#modalPrescriptionMedicamentsTitle').html(
        '<i class="ti ti-pill me-2" aria-hidden="true"></i>Ajouter les médicaments au bon ' +
        $('<div>').text($('#numeroBon').val()).html()
    );

    var firstModalInstance = window.bootstrap.Modal.getOrCreateInstance(firstModal);
    var medicationModalInstance = window.bootstrap.Modal.getOrCreateInstance(medicationModal);
    firstModal.addEventListener('hidden.bs.modal', function() {
        $('#modalPrescriptionMedicamentsBody').append(window.prescriptionBonFormShell);
        $('#modalPrescriptionMedicamentsBody').append($('#retour_verif, #retour_verif_medicament'));
        medicationModalInstance.show();
    }, { once: true });
    firstModalInstance.hide();
}

function ouvrirPrescriptionBon(button) {
    document.getElementById('numeroBon').value = button.dataset.numeroBon;
    startVerificationBonPrescription();
}

function startVerificationBonPrescription() {
    var btn = document.getElementById('btn_verifier_prescription');
    btn.classList.add('is-loading');
    btn.disabled = true;
    // Appel de la fonction réelle
    if (typeof verificationBonPrescription === 'function') {
        var retour = verificationBonPrescription();
        if (retour && typeof retour.always === 'function') {
            retour.always(function() {
                btn.classList.remove('is-loading');
                btn.disabled = false;
            });
        } else if (retour && typeof retour.finally === 'function') {
            retour.finally(function() {
                btn.classList.remove('is-loading');
                btn.disabled = false;
            });
        } else {
            btn.classList.remove('is-loading');
            btn.disabled = false;
        }
    }
}
</script>
<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>
