@php
    $examensDemandes = $examens_demandes ?? [];
    $examensAccordes = $examens_accordes ?? [];
    $nomsDemandes = [];
    $nomsAccordes = [];

    foreach ($examensDemandes as $examen) {
        $nomsDemandes[] = $examen->denomination ?? '';
    }

    foreach ($examensAccordes as $examen) {
        $nomsAccordes[] = $examen->denomination ?? '';
    }

    $examensRefuses = array_merge(
        array_diff($nomsDemandes, $nomsAccordes),
        array_diff($nomsAccordes, $nomsDemandes)
    );
@endphp
<style>
    .request-detail {
        display: grid;
        gap: 0.75rem;
        color: #263238;
    }

    .request-detail__patient,
    .request-detail__section {
        border: 1px solid #e6eaee;
        border-radius: 12px;
        background: #fff;
    }

    .request-detail__patient {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
    }

    .request-detail__avatar {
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

    .request-detail__patient-copy {
        min-width: 0;
        display: grid;
        gap: 2px;
    }

    .request-detail__eyebrow {
        color: #7b8794;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .request-detail__patient-name {
        overflow-wrap: anywhere;
        color: #25313b;
        font-size: 0.9rem;
        font-weight: 750;
    }

    .request-detail__patient-meta {
        color: #768390;
        font-size: 0.72rem;
    }

    .request-detail__section {
        overflow: hidden;
    }

    .request-detail__section-heading {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.7rem 0.8rem;
        border-bottom: 1px solid #edf0f2;
        color: #344054;
        font-size: 0.8rem;
        font-weight: 750;
    }

    .request-detail__section-heading i {
        color: var(--detail-accent, #667085);
        font-size: 1rem;
    }

    .request-detail__count {
        margin-left: auto;
        padding: 0.15rem 0.5rem;
        border-radius: 999px;
        background: #f2f4f7;
        color: #475467;
        font-size: 0.68rem;
        font-weight: 750;
    }

    .request-detail__items {
        display: grid;
        gap: 0;
        padding: 0 0.8rem;
    }

    .request-detail__item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.6rem;
        padding: 0.65rem 0;
        border-bottom: 1px solid #f0f2f4;
        font-size: 0.76rem;
    }

    .request-detail__item:last-child {
        border-bottom: 0;
    }

    .request-detail__item-name {
        min-width: 0;
        overflow-wrap: anywhere;
        color: #344054;
        font-weight: 600;
    }

    .request-detail__amount {
        flex: 0 0 auto;
        color: #475467;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .request-detail__empty {
        margin: 0;
        padding: 0.8rem;
        color: #87919d;
        font-size: 0.74rem;
    }

    .request-detail__section--approved { --detail-accent: #16834a; }
    .request-detail__section--requested { --detail-accent: #c27a12; }
    .request-detail__section--refused { --detail-accent: #c62828; }

    @media (max-width: 480px) {
        .request-detail__item {
            flex-direction: column;
            gap: 0.25rem;
        }
    }
</style>

<div class="request-detail">
    <section class="request-detail__patient" aria-label="Informations de l’assuré">
        <span class="request-detail__avatar" aria-hidden="true"><i class="ti ti-user"></i></span>
        <div class="request-detail__patient-copy">
            <span class="request-detail__eyebrow">Assuré</span>
            <strong class="request-detail__patient-name">{{ $nomassure ?? 'Nom non renseigné' }}</strong>
            <span class="request-detail__patient-meta">Matricule : {{ $matricule ?? 'Non renseigné' }}</span>
        </div>
    </section>

    <section class="request-detail__section request-detail__section--requested">
        <div class="request-detail__section-heading">
            <i class="ti ti-clipboard-list" aria-hidden="true"></i>
            <span>Examens demandés</span>
            <span class="request-detail__count">{{ count($examensDemandes) }}</span>
        </div>
        <div class="request-detail__items">
            @forelse($examensDemandes as $examen)
                <div class="request-detail__item">
                    <span class="request-detail__item-name">{{ $examen->denomination ?? 'Examen' }}</span>
                    <span class="request-detail__amount">{{ number_format((float)($examen->valeur_b_z_montant_applique ?? 0), 0, ',', '.') }} F CFA</span>
                </div>
            @empty
                <p class="request-detail__empty">Aucun examen demandé.</p>
            @endforelse
        </div>
    </section>

    <section class="request-detail__section request-detail__section--approved">
        <div class="request-detail__section-heading">
            <i class="ti ti-circle-check" aria-hidden="true"></i>
            <span>Examens accordés</span>
            <span class="request-detail__count">{{ count($examensAccordes) }}</span>
        </div>
        <div class="request-detail__items">
            @forelse($examensAccordes as $examen)
                <div class="request-detail__item">
                    <span class="request-detail__item-name">{{ $examen->denomination ?? 'Examen' }}</span>
                    <span class="request-detail__amount">{{ number_format((float)($examen->valeur_b_z_montant_applique ?? 0), 0, ',', '.') }} F CFA</span>
                </div>
            @empty
                <p class="request-detail__empty">Aucun examen accordé.</p>
            @endforelse
        </div>
    </section>

    <section class="request-detail__section request-detail__section--refused">
        <div class="request-detail__section-heading">
            <i class="ti ti-circle-x" aria-hidden="true"></i>
            <span>Examens refusés</span>
            <span class="request-detail__count">{{ count($examensRefuses) }}</span>
        </div>
        <div class="request-detail__items">
            @forelse($examensRefuses as $examen)
                <div class="request-detail__item">
                    <span class="request-detail__item-name">{{ $examen }}</span>
                </div>
            @empty
                <p class="request-detail__empty">Aucun examen refusé.</p>
            @endforelse
        </div>
    </section>
</div>