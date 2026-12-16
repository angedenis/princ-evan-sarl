<style>
    .details-refus-container {
        padding: 0;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .details-refus-header {
        background: #d97706;
        color: white;
        padding: 1.5rem;
        border-radius: 0;
        flex-shrink: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .details-refus-header h5 {
        margin: 0;
        font-weight: 700;
        font-size: 1.3rem;
        flex-grow: 1;
        color:white;
    }

    .close-offcanvas-btn {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        width: 36px;
        height: 36px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 700;
        transition: all 0.3s ease;
        flex-shrink: 0;
        margin-left: 1rem;
    }

    .close-offcanvas-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255, 255, 255, 0.5);
        transform: scale(1.05);
    }

    .close-offcanvas-btn:active {
        transform: scale(0.95);
    }

    .details-refus-body {
        padding: 2rem;
        overflow-y: auto;
        flex-grow: 1;
        -webkit-overflow-scrolling: touch;
    }

    /* Scrollbar personnalisée */
    .details-refus-body::-webkit-scrollbar {
        width: 8px;
    }

    .details-refus-body::-webkit-scrollbar-track {
        background: #f8fafc;
    }

    .details-refus-body::-webkit-scrollbar-thumb {
        background: #d97706;
        border-radius: 4px;
    }

    .details-refus-body::-webkit-scrollbar-thumb:hover {
        background: #ea580c;
    }

    .info-group {
        margin-bottom: 1.5rem;
    }

    .info-label {
        font-weight: 700;
        color: #d97706;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .info-value {
        color: #1f2937;
        font-weight: 500;
        font-size: 1rem;
        padding: 0.75rem;
        background: #f8fafc;
        border-left: 3px solid #667eea;
        border-radius: 0 4px 4px 0;
    }

    .motif-refus-box {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.05) 100%);
        border: 2px solid #c7d2fe;
        border-radius: 12px;
        padding: 1rem;
        margin: 1.5rem 0;
    }

    .motif-refus-box .info-label {
        color: #667eea;
    }

    .motif-refus-text {
        color: #423a7d;
        font-weight: 600;
        font-size: 1.05rem;
        line-height: 1.6;
    }

    .badge-section {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .badge-refus {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    }

    .divider {
        height: 1px;
        background: linear-gradient(90deg, transparent, #e5e7eb, transparent);
        margin: 1.5rem 0;
    }

    .operator-info {
        background: #f8fafc;
        padding: 1rem;
        border-radius: 8px;
        border-left: 4px solid #f59e0b;
    }

    .operator-info .info-label {
        color: #f59e0b;
    }

    @media (max-width: 768px) {
        .details-refus-body {
            padding: 1.5rem 1rem;
        }

        .details-refus-header {
            padding: 1rem;
        }

        .details-refus-header h5 {
            font-size: 1.1rem;
        }
    }

    .examens-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-top: 0.25rem;
}

.examen-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.65rem 0.75rem;
    background: #f8fafc;
    border-left: 3px solid #d97706;
    border-radius: 0 6px 6px 0;
    transition: background 0.2s ease;
}

.examen-item:hover {
    background: #fef3c7;
}

.examen-numero {
    background: #d97706;
    color: white;
    font-size: 0.75rem;
    font-weight: 700;
    min-width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 1px;
}

.examen-content {
    flex: 1;
}

.examen-libelle {
    color: #1f2937;
    font-weight: 600;
    font-size: 0.95rem;
    line-height: 1.4;
}

.examen-famille {
    color: #6b7280;
    font-size: 0.8rem;
    margin-top: 0.2rem;
    font-style: italic;
}
</style>

@php
    use App\Models\All_model;
    $all_model = $all_model ?? new All_model();
@endphp

<div class="details-refus-container">
    <div class="details-refus-header">
        <h5>
             Détails de la Prise en Charge Refusée
        </h5>
        <button
            type="button"
            class="close-offcanvas-btn"
            data-bs-dismiss="offcanvas"
            aria-label="Fermer"
            title="Fermer le détail">
            <i class="ti ti-x"></i>
        </button>
    </div>

    <div class="details-refus-body">
        <!-- NUMERO DE BON -->
        <div class="info-group">
            <div class="info-label"><i class="ti ti-hash me-1"></i> Numéro de Bon/Demande</div>
            <div class="info-value">
                <strong>{{ $demande->numdemande ?? $numdemande ?? 'N/A' }}</strong>
            </div>
        </div>

        <!-- INFORMATIONS ASSURE -->
        <div class="divider"></div>
        <div class="info-group">
            <div class="info-label"><i class="ti ti-user me-1"></i> Assuré</div>
            <div class="info-value">
                @if(isset($demande->nomassure))
                    <strong>{{ $demande->nomassure }}</strong><br>
                    <small>Matricule: {{ $demande->matricule ?? 'N/A' }}</small>
                @else
                    N/A
                @endif
            </div>
        </div>

        <!-- PRESTATAIRE -->
        <div class="info-group">
            <div class="info-label"><i class="ti ti-building-hospital me-1"></i> Prestataire</div>
            <div class="info-value">
                {{ $demande->nompresta ?? 'N/A' }}
            </div>
        </div>

        <!-- SOCIETE/CLIENT -->
        <div class="info-group">
            <div class="info-label"><i class="ti ti-building me-1"></i> Société</div>
            <div class="info-value">
                {{ $demande->nomcli ?? 'N/A' }}
            </div>
        </div>

        <!-- MOTIF DE REFUS (MISE EN EVIDENCE) -->
        <div class="motif-refus-box">
            <div class="info-label"><i class="ti ti-alert-circle me-1"></i> Motif du Refus</div>
            <div class="motif-refus-text">
                {{ $demande->motifrefus ?? 'Motif non spécifié' }}
            </div>
        </div>

        <!-- INFORMATIONS CLINIQUES CONDITIONNELLES -->
        <div class="divider"></div>
        @if($is_ana_rad ?? false)
            <!-- POUR LES DEMANDES D'ANALYSE ET RADIO -->
            <div class="info-group">
                <div class="info-label"><i class="ti ti-stethoscope me-1"></i> Renseignement Clinique</div>
                <div class="info-value">
                    {{ $demande->renseigclini ?? 'Aucun renseignement clinique' }}
                </div>
            </div>

        @else
            <!-- POUR LES AUTRES DEMANDES (HOSPIT, MATERNITE, ETC.) -->
            <div class="info-group">
                <div class="info-label"><i class="ti ti-hospital-box me-1"></i> Motif Hospitalisation</div>
                <div class="info-value">
                    {{ $demande->motifhospit ?? 'Aucun motif d\'hospitalisation' }}
                </div>
            </div>
        @endif

        <!-- DATES ET HEURES -->
        <div class="divider"></div>
        <div class="row">
            <div class="col-md-6">
                <div class="info-group">
                    <div class="info-label"><i class="ti ti-calendar me-1"></i> Date de Demande</div>
                    <div class="info-value">
                        {{ date_fr($demande->date ?? '') ?? 'N/A' }}
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-group">
                    <div class="info-label"><i class="ti ti-clock me-1"></i> Heure de Demande</div>
                    <div class="info-value">
                        {{ $demande->heure ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- DATE ET HEURE DE REFUS -->
        @if($demande->daterefus ?? null)
        <div class="row">
            <div class="col-md-6">
                <div class="info-group">
                    <div class="info-label"><i class="ti ti-calendar-x me-1"></i> Date de Refus</div>
                    <div class="info-value">
                        {{ date_fr($demande->daterefus) ?? 'N/A' }}
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-group">
                    <div class="info-label"><i class="ti ti-clock me-1"></i> Heure de Refus</div>
                    <div class="info-value">
                        {{ $demande->heurerefus ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- OPERATEUR (SI DISPONIBLE) -->
        @if($demande->user_refus ?? null)
        <div class="divider"></div>
        <div class="operator-info">
            <div class="info-label"><i class="ti ti-user-check me-1"></i> Opérateur qui a Refusé</div>
            <div class="info-value">
                @php
                    $operator_name = $all_model->get_field_by_id('user','user_first_name', 'user_username', $demande->user_refus);
                @endphp
                {{ $operator_name ?? $demande->user_refus ?? 'N/A' }}
            </div>
        </div>
        @endif

        <!-- EXAMENS DEMANDES -->
        @if(!empty($details_anals) && count($details_anals) > 0)
            <div class="divider"></div>
            <div class="info-group">
                <div class="info-label"><i class="ti ti-microscope me-1"></i> Examens Demandés</div>
                <div class="examens-list">
                    @foreach($details_anals as $index => $examen)
                    <div class="examen-item">
                        <span class="examen-numero">{{ $index + 1 }}</span>
                        <div class="examen-content">
                            <div class="examen-libelle">{{ $examen->denomination ??  'N/A' }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        @endif
        <!-- ACTION BUTTONS -->
        <div class="divider"></div>
        <div class="text-center" style="padding-top: 1rem;">
            @if(session()->get('userdata')['user_codpresta'] == 1)
                @php
                    $motif_safe = str_replace(["'", "\"", "\r", "\n"], ["\\'", "\\\"", "", " "], $demande->motifrefus ?? '');
                    $nom_safe = str_replace(["'", "\"", "\r", "\n"], ["\\'", "\\\"", "", " "], $demande->nomassure ?? '');
                @endphp
                <button
                    onclick="offcanvas_universel('renvoi_message_refus', '{{ $motif_safe }}', '{{ $demande->contact_patient ?? '' }}', '{{ $demande->numdemande ?? $numdemande }}', '{{ $demande->matricule ?? '' }}', '{{ $nom_safe }}');"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvas_universel"
                    aria-controls="offcanvasEnd"
                    title="Envoyer le message de refus"
                    type="button"
                    class="btn btn-warning"
                    style="border-radius: 8px; font-weight: 600;">
                    <i class="ti ti-send me-2"></i> Renvoyer le Message de Refus
                </button>
            @endif
        </div>
    </div>
</div>

