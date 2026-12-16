<style>
    .dental-detail {
        display: grid;
        gap: 0.75rem;
        color: #263238;
    }

    .dental-detail__patient,
    .dental-detail__section {
        border: 1px solid #e6eaee;
        border-radius: 12px;
        background: #fff;
    }

    .dental-detail__patient {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
    }

    .dental-detail__avatar {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #fff1f1;
        color: #c62828;
        font-size: 1.2rem;
    }

    .dental-detail__patient-copy {
        min-width: 0;
        display: grid;
        gap: 2px;
    }

    .dental-detail__eyebrow {
        color: #7b8794;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .dental-detail__patient-name {
        overflow-wrap: anywhere;
        color: #25313b;
        font-size: 0.9rem;
        font-weight: 750;
    }

    .dental-detail__patient-meta {
        color: #768390;
        font-size: 0.72rem;
    }

    .dental-detail__section {
        overflow: hidden;
    }

    .dental-detail__section-heading {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.7rem 0.8rem;
        border-bottom: 1px solid #edf0f2;
        color: #344054;
        font-size: 0.8rem;
        font-weight: 750;
    }

    .dental-detail__section-heading i {
        color: #c62828;
        font-size: 1rem;
    }

    .dental-detail__count {
        margin-left: auto;
        padding: 0.15rem 0.5rem;
        border-radius: 999px;
        background: #fff1f1;
        color: #a61b22;
        font-size: 0.68rem;
        font-weight: 750;
    }

    .dental-detail__items {
        display: grid;
        gap: 0.5rem;
        padding: 0.7rem;
    }

    .dental-detail__item {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.65rem;
        border: 1px solid #edf0f2;
        border-radius: 10px;
        background: #fbfcfd;
    }

    .dental-detail__tooth {
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: #eef7f1;
        color: #16834a;
    }

    .dental-detail__item-copy {
        min-width: 0;
        display: grid;
        gap: 0.2rem;
    }

    .dental-detail__tooth-name {
        color: #344054;
        font-size: 0.75rem;
        font-weight: 750;
    }

    .dental-detail__treatment {
        color: #667085;
        font-size: 0.74rem;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .dental-detail__empty {
        margin: 0;
        padding: 0.85rem;
        color: #87919d;
        font-size: 0.74rem;
        text-align: center;
    }
</style>

<div class="dental-detail">
    <section class="dental-detail__patient" aria-label="Informations de l’assuré">
        <span class="dental-detail__avatar" aria-hidden="true"><i class="ti ti-user"></i></span>
        <div class="dental-detail__patient-copy">
            <span class="dental-detail__eyebrow">Assuré</span>
            <strong class="dental-detail__patient-name">{{ $nomassure ?? 'Nom non renseigné' }}</strong>
            <span class="dental-detail__patient-meta">
                Matricule : {{ $matricule ?? 'Non renseigné' }}
                @if(!empty($champ_bd)) · {{ $champ_bd }} @endif
            </span>
        </div>
    </section>

    <section class="dental-detail__section">
        <div class="dental-detail__section-heading">
            <i class="ti ti-dental" aria-hidden="true"></i>
            <span>Soins dentaires</span>
            <span class="dental-detail__count">{{ count($details ?? []) }}</span>
        </div>
        <div class="dental-detail__items">
            @forelse($details ?? [] as $soin)
                <article class="dental-detail__item">
                    <span class="dental-detail__tooth" aria-hidden="true"><i class="ti ti-dental"></i></span>
                    <div class="dental-detail__item-copy">
                        <strong class="dental-detail__tooth-name">{{ $soin->nomdent ?? 'Dent' }}</strong>
                        <span class="dental-detail__treatment">{{ $soin->traitement ?? 'Traitement non renseigné' }}</span>
                    </div>
                </article>
            @empty
                <p class="dental-detail__empty">Aucun soin dentaire trouvé pour cette prise en charge.</p>
            @endforelse
        </div>
    </section>
</div>
