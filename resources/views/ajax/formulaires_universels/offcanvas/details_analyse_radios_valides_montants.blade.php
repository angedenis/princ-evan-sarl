@php
    $tableau_examens_accordes = [];
@endphp
<style>
    .montant-offcanvas {
        background: linear-gradient(135deg, #f8fbff 0%, #f3f6ff 100%);
        border-radius: 16px;
        padding: 1rem 1.25rem;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.12);
        border: 1px solid #e8ecff;
    }
    .montant-card {
        border: 1px solid #e6eafc;
        border-radius: 14px;
        box-shadow: 0 6px 18px rgba(31, 41, 55, 0.08);
        overflow: hidden;
    }
    .montant-card .card-header {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        font-weight: 700;
        border: none;
        padding: 0.75rem 1rem;
    }
    .montant-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.2rem 0.65rem;
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
        font-size: 0.85rem;
    }
    .montant-metrics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.5rem;
    }
    .metric {
        background: #f8fafc;
        border: 1px dashed #c7d2fe;
        border-radius: 10px;
        padding: 0.5rem 0.7rem;
        text-align: center;
        font-size: 0.85rem;
    }
    .metric strong {
        display: block;
        color: #1f2937;
        font-size: 0.95rem;
    }
    .calc-line {
        font-size: 0.85rem;
        color: #4b5563;
    }
    .montant-label {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    .action-note {
        font-size: 0.8rem;
        color: #6b7280;
    }
    .montant-actions .btn {
        min-width: 120px;
        font-weight: 600;
        border-radius: 10px;
    }
    .montant-actions .btn.loading {
        opacity: 0.8;
        pointer-events: none;
    }
    .montant-actions .btn .spinner-border {
        width: 0.9rem;
        height: 0.9rem;
    }
    @media (max-width: 768px) {
        .montant-metrics {
            grid-template-columns: 1fr;
        }
    }
</style>
<div class="offcanvas-header">
    <span class="badge rounded-pill bg-danger">Prise en charge : <strong>{{$numbon ?? ''}}</strong></span>
    <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0">
    <div class="montant-offcanvas mb-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div>
                <div class="fw-bold">Modification des montants des examens accordes</div>
                <div class="action-note">Les montants sont mis a jour examen par examen.</div>
            </div>
            <span class="badge bg-label-primary">{{count($examens_accordes ?? [])}} examen(s)</span>
        </div>
    </div>
    <div class="divider divider-dashed">
        <div class="divider-text">
            <strong>Informations du patient</strong>
        </div>
    </div>
    <div class="customer-avatar-section">
        <div class="d-flex align-items-center flex-column">
            <img class="img-fluid rounded my-3" src="{{photo_assure($matricule)}}" height="110" width="110" alt="Photo assure" />
            <div class="customer-info text-center">
                <h4 class="mb-1">{{$nomassure ?? ''}}</h4>
                <small>Matricule : {{$matricule ?? ''}}</small><br>
            </div>
        </div>
    </div>

    <div class="divider divider-dashed">
        <div class="divider-text">
            <strong>Examens accordes (modification des montants)</strong>
        </div>
    </div>

    @if(session()->has('userdata') && (session()->get('userdata')['user_profil'] == '1' || session()->get('userdata')['user_profil'] == '7' || session()->get('userdata')['user_profil'] == '3' ))
        <div class="row">
            @foreach($examens_accordes as $value)
                @php
                    $tableau_examens_accordes[] = $value->denomination;
                    $montant_applique = $value->valeur_b_z_montant_applique ?? 0;
                    $montant_souscrit = $value->valeur_b_z_montant_souscrit ?? 0;
                    $cotation = $value->cot ?? 0;
                    $final_applique = $cotation ? ($montant_applique * $cotation) : $montant_applique;
                    $final_souscrit = $cotation ? ($montant_souscrit * $cotation) : $montant_souscrit;
                @endphp
                <div class="col-md-12 mb-3">
                    <div class="card montant-card">
                        <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <span class="montant-badge">Examen</span>
                                <span class="ms-2">{{$value->denomination}}</span>
                            </div>
                            <span class="montant-badge">Cotation: {{$cotation ?: 1}}</span>
                        </div>
                        <div class="card-body">
                            <div class="montant-metrics mb-3">
                                <div class="metric">
                                    Base applique
                                    <strong>{{number_format($montant_applique, 0, ',', '.')}} F</strong>
                                </div>
                                <div class="metric">
                                    Base souscrit
                                    <strong>{{number_format($montant_souscrit, 0, ',', '.')}} F</strong>
                                </div>
                                <div class="metric">
                                    Cotation
                                    <strong>{{$cotation ?: 1}}</strong>
                                </div>
                            </div>
                            <div class="row g-2 montant-actions">
                                <div class="col-md-6">
                                    <div class="montant-label">Montant applique</div>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="montant_applique_{{$value->numdetailanal}}" value="{{$montant_applique}}" min="0" step="0.01">
                                        <button type="button" class="btn btn-primary" onclick="modifierMontantExamen('{{$value->numdetailanal}}','applique', this)">Enregistrer</button>
                                    </div>
                                    <div class="calc-line mt-1">Calcul: {{$montant_applique}} x {{$cotation ?: 1}} = <strong>{{number_format($final_applique, 0, ',', '.')}} F</strong></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="montant-label">Montant souscrit</div>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="montant_souscrit_{{$value->numdetailanal}}" value="{{$montant_souscrit}}" min="0" step="0.01">
                                        <button type="button" class="btn btn-success" onclick="modifierMontantExamen('{{$value->numdetailanal}}','souscrit', this)">Enregistrer</button>
                                    </div>
                                    <div class="calc-line mt-1">Calcul: {{$montant_souscrit}} x {{$cotation ?: 1}} = <strong>{{number_format($final_souscrit, 0, ',', '.')}} F</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">
            Vous n'avez pas l'autorisation de modifier les montants.
        </div>
    @endif
</div>

<input type="hidden" value="{{$table ?? ''}}" id="table">
<input type="hidden" value="{{$champ_bd ?? ''}}" id="champ_bd">
<input type="hidden" value="{{$numbon ?? ''}}" id="numbon">

<script>
    function fermerOffcanvasUniversel() {
        var closeBtn = document.getElementById('btn_ferme_offcanvas');
        if (closeBtn) {
            closeBtn.click();
            return;
        }
        var offcanvasEl = document.getElementById('offcanvas_universel');
        if (offcanvasEl && window.bootstrap) {
            var instance = bootstrap.Offcanvas.getInstance(offcanvasEl);
            if (!instance) {
                instance = new bootstrap.Offcanvas(offcanvasEl);
            }
            instance.hide();
        }
    }

    function modifierMontantExamen(numdetailanal, typeMontant, btn) {
        var inputId = typeMontant === 'souscrit' ? '#montant_souscrit_' + numdetailanal : '#montant_applique_' + numdetailanal;
        var nouveauMontant = $(inputId).val();

        if (nouveauMontant === '' || isNaN(nouveauMontant) || Number(nouveauMontant) < 0) {
            Swal.fire({
                icon: 'error',
                title: 'Montant invalide'
            });
            return;
        }

        var $btn = btn ? $(btn) : null;
        var originalText = $btn ? $btn.html() : '';
        if ($btn) {
            $btn.addClass('loading').prop('disabled', true);
            $btn.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Traitement');
        }

        $.ajax({
            url: '{{ url('modifier_b_z_montant') }}',
            type: 'post',
            dataType: 'json',
            data: {
                numdetailanal: numdetailanal,
                nouveau_montant: nouveauMontant,
                type_montant: typeMontant,
                _token: '{{ csrf_token() }}'
            },
            success: function(resp) {
                if (resp && resp.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Montant modifie'
                    }).then(function() {
                        fermerOffcanvasUniversel();
                    });
                    setTimeout(fermerOffcanvasUniversel, 300);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: resp && resp.message ? resp.message : 'Erreur lors de la modification'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur serveur'
                });
            },
            complete: function() {
                if ($btn) {
                    $btn.removeClass('loading').prop('disabled', false).html(originalText);
                }
            }
        });
    }
</script>
