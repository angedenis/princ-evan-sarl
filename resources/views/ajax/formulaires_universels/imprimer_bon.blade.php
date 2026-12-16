<style>
    .print-bon-page {
        --print-ink: #303844;
        --print-muted: #727d89;
        --print-line: #f0d7d8;
        --print-primary: #d71920;
        --print-primary-dark: #a90f16;
        --print-soft: #fff1f1;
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
        background: linear-gradient(118deg, #242831 0%, #3b292d 62%, #751d23 100%);
        box-shadow: 0 18px 42px rgba(106, 20, 26, .16);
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
        color: #ffd5d7;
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
        box-shadow: 0 16px 45px rgba(106, 20, 26, .07);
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
        box-shadow: 0 0 0 4px rgba(215, 25, 32, .12);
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
        box-shadow: 0 10px 22px rgba(169, 15, 22, .2);
        color: #fff;
        font-size: .98rem;
        font-weight: 750;
        transition: transform .18s, box-shadow .18s;
    }

    .print-bon-submit:hover {
        box-shadow: 0 14px 28px rgba(169, 15, 22, .28);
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
        background: linear-gradient(145deg, #242831 0%, #3b292d 58%, #751d23 100%);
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
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="print-bon-page">
        <nav class="print-bon-breadcrumb" aria-label="Fil d'Ariane">
            <a href="{{ url('/') }}">Accueil</a>
            <span aria-hidden="true">/</span>
            <span>{{ $bandeau ?? 'Impression d’un bon' }}</span>
        </nav>

        <header class="print-bon-hero">
            <div class="print-bon-hero-icon" aria-hidden="true">
                <i class="ti ti-printer"></i>
            </div>
            <div class="print-bon-hero-copy">
                <span class="print-bon-eyebrow">Documents de prise en charge</span>
                <h1>Impression d’un bon</h1>
                <p>Retrouvez le document de consultation et préparez son impression.</p>
            </div>
            <span class="print-bon-format"><i class="ti ti-file-type-pdf"></i> Document A4</span>
        </header>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7">
                <section class="print-bon-panel">
                    <span class="print-bon-step">
                        <span class="print-bon-step-number">01</span>
                        Recherche du document
                    </span>
                    <h2>Renseignez le numéro du bon</h2>

                    <form onsubmit="impressionBonConsultation(); return false;">
                        <label for="numbon" class="print-bon-label">Numéro du bon</label>
                        <div class="print-bon-input-wrap">
                            <i class="ti ti-hash" aria-hidden="true"></i>
                            <input
                                class="print-bon-input"
                                type="text"
                                id="numbon"
                                placeholder="Saisir le numéro du bon"
                                autocomplete="off"
                                aria-describedby="print-bon-hint"
                                onkeypress="return activate_alphanum(event);">
                        </div>
                        <p class="print-bon-hint" id="print-bon-hint">
                            <i class="ti ti-info-circle" aria-hidden="true"></i>
                            <span>Utilisez le numéro du bon enregistré lors de la consultation. Il sera vérifié avant l’ouverture du document.</span>
                        </p>
                        <button type="submit" class="print-bon-submit">
                            <i class="ti ti-search" aria-hidden="true"></i>
                            Vérifier et imprimer
                        </button>
                    </form>
                </section>
            </div>

            <div class="col-lg-5">
                <aside class="print-bon-aside">
                    <div class="print-bon-preview" aria-hidden="true">
                        <span></span><span></span><span></span><span></span><span></span><span></span>
                    </div>
                    <h2>Votre feuille de prise en charge</h2>
                    <p>Le document imprimable rassemble les informations du patient, l’acte, les montants et les prescriptions disponibles.</p>
                    <ol class="print-bon-steps">
                        <li><i class="ti ti-shield-check" aria-hidden="true"></i><span>Vérification du numéro saisi</span></li>
                        <li><i class="ti ti-file-check" aria-hidden="true"></i><span>Génération de la feuille A4</span></li>
                        <li><i class="ti ti-printer" aria-hidden="true"></i><span>Impression et signatures</span></li>
                    </ol>
                </aside>
            </div>
        </div>

        <div id="div_retour" class="col-12" aria-live="polite"></div>
    </div>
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
