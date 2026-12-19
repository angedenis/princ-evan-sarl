<style>
    .print-bon-page {
        --print-ink: #203d50;
        --print-muted: #668093;
        --print-line: #dce8ee;
        --print-primary: #1d78a9;
        --print-primary-dark: #155d87;
        --print-soft: #edf6fb;
        color: var(--print-ink);
        padding-bottom: 2rem;
    }

    .print-bon-breadcrumb {
        display: flex;
        align-items: center;
        gap: .55rem;
        margin-bottom: 1.5rem;
        color: var(--print-muted);
        font-size: .9rem;
    }

    .print-bon-breadcrumb a {
        padding: 0;
        border: 0;
        background: none;
        color: var(--print-primary-dark);
        font-weight: 700;
        text-decoration: none;
    }

    .print-bon-breadcrumb a:hover {
        text-decoration: underline;
    }

    .print-bon-hero {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.6rem;
        padding: 26px clamp(18px, 3vw, 32px);
        border-radius: 20px;
        background: linear-gradient(118deg, #124d72 0%, #176b97 62%, #278bb4 100%);
        box-shadow: 0 18px 42px rgba(21, 93, 135, .16);
    }

    .print-bon-hero-icon {
        display: grid;
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 18px;
        background: rgba(255, 255, 255, .1);
        color: #fff;
        font-size: 1.6rem;
    }

    .print-bon-eyebrow {
        display: block;
        margin-bottom: .2rem;
        color: #bce2f3;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .print-bon-hero-copy {
        min-width: 0;
        flex: 1 1 auto;
    }

    .print-bon-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .print-bon-hero p {
        margin: .35rem 0 0;
        color: rgba(255, 255, 255, .76);
    }

    .print-bon-format {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .55rem .8rem;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 999px;
        background: rgba(255, 255, 255, .1);
        color: #fff;
        font-size: .8rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .print-bon-panel {
        height: 100%;
        padding: clamp(1.2rem, 3vw, 2rem);
        border: 1px solid var(--print-line);
        border-top: 3px solid var(--print-primary);
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 16px 45px rgba(21, 93, 135, .07);
    }

    .print-bon-step {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin-bottom: .8rem;
        color: var(--print-primary);
        font-size: .74rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .print-bon-step-number {
        display: grid;
        width: 25px;
        height: 25px;
        place-items: center;
        border-radius: 50%;
        background: var(--print-soft);
        font-size: .72rem;
    }

    .print-bon-panel h2 {
        margin: 0 0 1.3rem;
        color: var(--print-ink);
        font-size: 1.25rem;
        font-weight: 750;
    }

    .print-bon-label {
        display: block;
        margin-bottom: .55rem;
        color: var(--print-ink);
        font-size: .9rem;
        font-weight: 700;
    }

    .print-bon-input-wrap {
        position: relative;
    }

    .print-bon-input-wrap i {
        position: absolute;
        top: 50%;
        left: 1rem;
        color: var(--print-primary-dark);
        font-size: 1.1rem;
        transform: translateY(-50%);
    }

    .print-bon-input {
        width: 100%;
        min-height: 56px;
        padding: .85rem 1rem .85rem 2.9rem;
        border: 1px solid var(--print-line);
        border-radius: 13px;
        background: #fffafa;
        color: var(--print-ink);
        font-size: 1rem;
        font-weight: 650;
        letter-spacing: .04em;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .print-bon-input:focus {
        border-color: var(--print-primary);
        outline: 0;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(29, 120, 169, .12);
    }

    .print-bon-hint {
        display: flex;
        align-items: flex-start;
        gap: .45rem;
        margin: .7rem 0 1.35rem;
        color: var(--print-muted);
        font-size: .82rem;
        line-height: 1.5;
    }

    .print-bon-hint i {
        margin-top: .1rem;
        color: var(--print-primary);
    }

    .print-bon-submit {
        display: flex;
        width: 100%;
        min-height: 54px;
        align-items: center;
        justify-content: center;
        gap: .65rem;
        border: 0;
        border-radius: 13px;
        background: linear-gradient(110deg, var(--print-primary), var(--print-primary-dark));
        box-shadow: 0 10px 22px rgba(21, 93, 135, .2);
        color: #fff;
        font-size: .98rem;
        font-weight: 750;
        transition: transform .18s, box-shadow .18s;
    }

    .print-bon-submit:hover {
        box-shadow: 0 14px 28px rgba(21, 93, 135, .28);
        color: #fff;
        transform: translateY(-1px);
    }

    .print-bon-aside {
        position: relative;
        overflow: hidden;
        height: 100%;
        min-height: 330px;
        padding: 1.5rem;
        border-radius: 22px;
        background: linear-gradient(145deg, #124d72 0%, #176b97 58%, #278bb4 100%);
        color: #fff;
    }

    .print-bon-aside::after {
        position: absolute;
        right: -52px;
        bottom: -90px;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255,255,255,.035), 0 0 0 50px rgba(255,255,255,.025);
        content: "";
    }

    .print-bon-preview {
        position: relative;
        z-index: 1;
        width: 105px;
        height: 126px;
        margin: 0 auto 1.3rem;
        padding: 12px 10px;
        border-radius: 6px;
        background: #fff;
        box-shadow: 0 12px 28px rgba(0, 0, 0, .18);
        transform: rotate(3deg);
    }

    .print-bon-preview::before {
        display: block;
        width: 45px;
        height: 7px;
        margin: 0 auto 10px;
        border-radius: 4px;
        background: var(--print-primary);
        content: "";
    }

    .print-bon-preview span {
        display: block;
        height: 5px;
        margin: 6px 0;
        border-radius: 4px;
        background: #f0e5e6;
    }

    .print-bon-preview span:nth-child(3),
    .print-bon-preview span:nth-child(6) {
        width: 72%;
    }

    .print-bon-preview span:nth-child(5) {
        height: 19px;
        border: 1px solid var(--print-line);
        background: #fff8f8;
    }

    .print-bon-aside h2 {
        position: relative;
        z-index: 1;
        margin: 0 0 .45rem;
        font-size: 1.08rem;
        font-weight: 750;
    }

    .print-bon-aside > p {
        position: relative;
        z-index: 1;
        margin: 0 0 1.2rem;
        color: rgba(255,255,255,.78);
        font-size: .87rem;
        line-height: 1.55;
    }

    .print-bon-steps {
        position: relative;
        z-index: 1;
        display: grid;
        gap: .8rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .print-bon-steps li {
        display: flex;
        align-items: center;
        gap: .7rem;
        color: rgba(255,255,255,.94);
        font-size: .84rem;
    }

    .print-bon-steps i {
        display: grid;
        width: 28px;
        height: 28px;
        flex: 0 0 28px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 50%;
        background: rgba(255,255,255,.1);
    }

    .print-bon-page #div_retour {
        display: none;
    }

    @media (max-width: 767.98px) {
        .print-bon-hero {
            align-items: flex-start;
        }

        .print-bon-hero-icon {
            width: 48px;
            height: 48px;
            flex-basis: 48px;
            border-radius: 14px;
        }

        .print-bon-format {
            display: none;
        }

        .print-bon-hero {
            flex-wrap: wrap;
            padding: 20px;
        }

        .print-bon-aside {
            min-height: 0;
        }
    }

    .print-bon-page {
        --print-ink: #203d50;
        --print-muted: #668093;
        --print-line: #dce8ee;
        --print-primary: #1d78a9;
        --print-primary-dark: #155d87;
        --print-soft: #edf6fb;
        max-width: 1100px;
        margin: 0 auto;
        color: var(--print-ink);
    }

    .print-bon-topline {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 30px;
    }

    .print-bon-breadcrumb {
        margin: 0;
        font-size: .78rem;
    }

    .print-bon-breadcrumb a {
        color: var(--print-primary-dark);
    }

    .print-bon-format {
        padding: 7px 11px;
        border: 1px solid #cfe2ed;
        border-radius: 7px;
        background: #f3f8fb;
        color: var(--print-primary-dark);
        font-size: .72rem;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .print-bon-heading {
        margin-bottom: 22px;
    }

    .print-bon-eyebrow {
        margin-bottom: 6px;
        color: var(--print-primary-dark);
        font-size: .68rem;
        letter-spacing: .12em;
    }

    .print-bon-heading h1 {
        margin: 0;
        color: var(--print-ink);
        font-size: clamp(1.7rem, 3vw, 2.3rem);
        font-weight: 780;
        letter-spacing: -.035em;
    }

    .print-bon-heading p {
        max-width: 650px;
        margin: 8px 0 0;
        color: var(--print-muted);
        font-size: .92rem;
    }

    .print-bon-process {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin: 0 0 18px;
        padding: 0;
        list-style: none;
    }

    .print-bon-process li {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 11px;
        padding: 13px 15px;
        border: 1px solid var(--print-line);
        border-radius: 10px;
        background: #fff;
    }

    .print-bon-process-index {
        display: grid;
        width: 31px;
        height: 31px;
        flex: 0 0 31px;
        place-items: center;
        border: 1px solid #cfe2ed;
        border-radius: 8px;
        background: #f3f8fb;
        color: var(--print-primary-dark);
        font-size: .73rem;
        font-weight: 800;
    }

    .print-bon-process li.is-current {
        border-color: #b7d5e5;
        background: #f3f8fb;
    }

    .print-bon-process li.is-current .print-bon-process-index {
        border-color: var(--print-primary);
        background: var(--print-primary);
        color: #fff;
    }

    .print-bon-process strong,
    .print-bon-process small {
        display: block;
    }

    .print-bon-process strong {
        color: var(--print-ink);
        font-size: .79rem;
        font-weight: 750;
    }

    .print-bon-process small {
        margin-top: 2px;
        color: var(--print-muted);
        font-size: .69rem;
    }

    .print-bon-panel {
        height: auto;
        padding: clamp(20px, 4vw, 34px);
        border: 1px solid #d5e7f0;
        border-radius: 14px;
        background: #f7fafc;
        box-shadow: none;
    }

    .print-bon-panel-heading {
        margin-bottom: 20px;
    }

    .print-bon-panel h2 {
        margin: 0;
        color: var(--print-ink);
        font-size: 1.15rem;
        font-weight: 760;
    }

    .print-bon-panel-heading p {
        margin: 5px 0 0;
        color: var(--print-muted);
        font-size: .83rem;
    }

    .print-bon-label {
        margin-bottom: 8px;
        color: #405d70;
        font-size: .82rem;
    }

    .print-bon-entry {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: stretch;
        gap: 12px;
    }

    .print-bon-input-wrap {
        min-width: 0;
    }

    .print-bon-input-wrap i {
        color: var(--print-primary);
    }

    .print-bon-input {
        min-height: 54px;
        border-color: #cbdde8;
        border-radius: 9px;
        background: #fff;
        font-size: 1rem;
    }

    .print-bon-input:focus {
        border-color: var(--print-primary);
        box-shadow: 0 0 0 3px rgba(29, 120, 169, .13);
    }

    .print-bon-hint {
        margin: 10px 0 0;
        color: var(--print-muted);
        font-size: .77rem;
    }

    .print-bon-hint i {
        color: var(--print-primary);
    }

    .print-bon-submit {
        width: auto;
        min-width: 205px;
        min-height: 54px;
        align-self: end;
        padding: 0 20px;
        border-radius: 9px;
        background: var(--print-primary-dark);
        box-shadow: none;
        font-size: .86rem;
    }

    .print-bon-submit:hover {
        background: #104c70;
        box-shadow: 0 6px 16px rgba(21, 93, 135, .16);
    }

    @media (max-width: 767.98px) {
        .print-bon-topline {
            align-items: flex-start;
            margin-bottom: 22px;
        }

        .print-bon-breadcrumb {
            flex-wrap: wrap;
        }

        .print-bon-process {
            gap: 7px;
        }

        .print-bon-process li {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
            padding: 11px;
        }

        .print-bon-process small {
            display: none;
        }

        .print-bon-entry {
            grid-template-columns: 1fr;
        }

        .print-bon-submit {
            width: 100%;
        }
    }

    @media (max-width: 420px) {
        .print-bon-topline {
            flex-direction: column;
            gap: 9px;
        }

        .print-bon-process li {
            padding: 9px;
        }

        .print-bon-process strong {
            font-size: .72rem;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <main class="print-bon-page">
        <div class="print-bon-topline">
        <nav class="print-bon-breadcrumb" aria-label="Fil d'Ariane">
            <a href="{{ url('/') }}">Accueil</a>
            <span aria-hidden="true">/</span>
            <span>{{ $bandeau ?? 'Impression d’un bon' }}</span>
        </nav>
        <span class="print-bon-format"><i class="ti ti-file-type-pdf" aria-hidden="true"></i> Document A4</span>
        </div>

        <header class="print-bon-heading">
            <span class="print-bon-eyebrow">ÉDITION DOCUMENTAIRE</span>
            <h1>Retrouver un bon à imprimer</h1>
            <p>Recherchez le document de consultation à partir de sa référence pour l’ouvrir dans un format prêt à imprimer.</p>
        </header>

        <ol class="print-bon-process" aria-label="Étapes d’impression">
            <li class="is-current" aria-current="step">
                <span class="print-bon-process-index">01</span>
                <span><strong>Référence</strong><small>Numéro du bon</small></span>
            </li>
            <li>
                <span class="print-bon-process-index">02</span>
                <span><strong>Vérification</strong><small>Contrôle du dossier</small></span>
            </li>
            <li>
                <span class="print-bon-process-index">03</span>
                <span><strong>Impression</strong><small>Ouverture du document</small></span>
            </li>
        </ol>

        <section class="print-bon-panel" aria-labelledby="printBonPanelTitle">
            <div class="print-bon-panel-heading">
                <h2 id="printBonPanelTitle">Saisir la référence du bon</h2>
                <p>Le numéro est vérifié avant l’ouverture du document.</p>
            </div>

            <form class="print-bon-form" role="search" onsubmit="impressionBonConsultation(); return false;">
                <label for="numbon" class="print-bon-label">Numéro du bon</label>
                <div class="print-bon-entry">
                    <div class="print-bon-input-wrap">
                        <i class="ti ti-hash" aria-hidden="true"></i>
                        <input
                            class="print-bon-input"
                            type="text"
                            id="numbon"
                            placeholder="Ex. 2026ABC123"
                            autocomplete="off"
                            aria-describedby="print-bon-hint"
                            onkeypress="return activate_alphanum(event);">
                    </div>
                    <button type="submit" class="print-bon-submit">
                        <i class="ti ti-search" aria-hidden="true"></i>
                        Vérifier et imprimer
                    </button>
                </div>
                <p class="print-bon-hint" id="print-bon-hint">
                    <i class="ti ti-info-circle" aria-hidden="true"></i>
                    <span>Utilisez la référence enregistrée lors de la consultation.</span>
                </p>
            </form>
        </section>

        <div id="div_retour" class="col-12" aria-live="polite"></div>
    </main>
</div>

<script>
    $(document).ready(function() {
        $('#numbon').on('input', function() {
            this.value = this.value.toUpperCase();
        });
    });

    function activate_alphanum(e) {
        const key = e.which || e.keyCode;
        if (key === 8 || key === 0) return true;
        const char = String.fromCharCode(key);
        if (/^[A-Z0-9]$/i.test(char)) return true;
        e.preventDefault();
        return false;
    }
</script>
