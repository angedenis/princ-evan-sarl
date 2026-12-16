<footer class="app-footer" aria-label="Pied de page">
    <div class="container-xxl">
        <div class="app-footer__inner">
            <div class="app-footer__identity">
                <span class="app-footer__mark" aria-hidden="true">
                    <i class="ti ti-building-hospital"></i>
                </span>
                <span class="app-footer__identity-copy">
                    <strong>PRINC'EVAN SARL</strong>
                    <span>Votre espace professionnel de santé</span>
                </span>
            </div>

            <div class="app-footer__details">
                <span class="app-footer__product">
                    <i class="ti ti-heartbeat" aria-hidden="true"></i>
                    PRINC' <span>EVAN</span>
                </span>
                <span class="app-footer__copyright">
                    © {{ now()->year }} PRINC'EVAN SARL · Tous droits réservés
                </span>
            </div>
        </div>
    </div>
</footer>

<style>
    .app-footer {
        --footer-accent: #d71920;
        flex: 0 0 auto;
        margin-top: auto;
        padding: 14px 0;
        border-top: 1px solid #e8edf4;
        background: linear-gradient(180deg, #fff 0%, #fbfcfe 100%);
    }

    .app-footer__inner,
    .app-footer__identity,
    .app-footer__details,
    .app-footer__product {
        display: flex;
        align-items: center;
    }

    .app-footer__inner {
        justify-content: space-between;
        gap: 20px;
        min-height: 54px;
    }

    .app-footer__identity {
        min-width: 0;
        gap: 11px;
    }

    .app-footer__mark {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        display: grid;
        place-items: center;
        border: 1px solid #f3d9da;
        border-radius: 12px;
        background: #fff3f3;
        color: var(--footer-accent);
        font-size: 1.15rem;
    }

    .app-footer__identity-copy {
        min-width: 0;
        display: grid;
        gap: 3px;
    }

    .app-footer__identity-copy strong {
        color: #27364b;
        font-size: 0.78rem;
        font-weight: 750;
        letter-spacing: 0.04em;
    }

    .app-footer__identity-copy > span {
        color: #8793a4;
        font-size: 0.72rem;
    }

    .app-footer__details {
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 8px 18px;
    }

    .app-footer__product {
        gap: 6px;
        color: #34445a;
        font-size: 0.72rem;
        font-weight: 750;
        letter-spacing: 0.08em;
        white-space: nowrap;
    }

    .app-footer__product > i {
        color: var(--footer-accent);
        font-size: 0.95rem;
    }

    .app-footer__product > span {
        color: #2878f0;
    }

    .app-footer__copyright {
        color: #8793a4;
        font-size: 0.72rem;
        text-align: right;
    }

    #affiche_les_pages {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        min-height: 0;
    }

    @media (max-width: 768px) {
        .app-footer {
            padding: 16px 0;
        }

        .app-footer__inner,
        .app-footer__details {
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }

        .app-footer__identity {
            justify-content: center;
        }

        .app-footer__details {
            gap: 7px;
        }

        .app-footer__copyright {
            text-align: center;
        }

    }
</style>
