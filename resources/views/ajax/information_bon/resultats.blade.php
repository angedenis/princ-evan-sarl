@if(!empty($resultats))
    @foreach($resultats as $resultat)
    <div class="info-detail-card">
        <div class="row">
            <div class="col-md-12 mb-3">
                <h5 class="text-primary fw-bold">
                    <i class="ti ti-file-text me-2"></i>{{ $resultat->type_bon }}
                </h5>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="info-label">Numéro du bon</div>
                <div class="info-value">
                    @if(isset($resultat->numordonnance))
                        {{ $resultat->numordonnance }}
                    @elseif(isset($resultat->numbon))
                        {{ $resultat->numbon }}
                    @elseif(isset($resultat->numpch))
                        {{ $resultat->numpch }}
                    @elseif(isset($resultat->numbonanal))
                        {{ $resultat->numbonanal }}
                    @endif
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="info-label">Date</div>
                <div class="info-value">
                    @if(isset($resultat->Dateservi))
                        {{ date('d/m/Y', strtotime($resultat->Dateservi)) }}
                    @elseif(isset($resultat->datepch))
                        {{ date('d/m/Y', strtotime($resultat->datepch)) }}
                    @elseif(isset($resultat->datebon))
                        {{ date('d/m/Y', strtotime($resultat->datebon)) }}
                    @endif
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="info-label">Assuré</div>
                <div class="info-value">{{ $resultat->nomassure ?? '' }} {{ $resultat->prenoms ?? '' }}</div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="info-label">Matricule</div>
                <div class="info-value">{{ $resultat->matricule ?? '' }}</div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="info-label">Prestataire</div>
                <div class="info-value">{{ $resultat->nompresta ?? 'N/A' }}</div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="info-label">Montant</div>
                <div class="info-value text-success fw-bold">
                    @if(isset($resultat->partsogemad))
                        {{ number_format($resultat->partsogemad, 0, ',', '.') }} FCFA
                    @elseif(isset($resultat->montanttotal))
                        {{ number_format($resultat->montanttotal, 0, ',', '.') }} FCFA
                    @elseif(isset($resultat->montant_brut))
                        {{ number_format($resultat->montant_brut, 0, ',', '.') }} FCFA
                    @endif
                </div>
            </div>
        </div>

        @if($resultat->type_bon == 'Pharmacie')
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="info-label">Ticket modérateur</div>
                <div class="info-value">{{ number_format($resultat->ticketmoderateur ?? 0, 0, ',', '.') }} FCFA</div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="info-label">Part assureur</div>
                <div class="info-value">{{ number_format($resultat->partassureur ?? 0, 0, ',', '.') }} FCFA</div>
            </div>
        </div>
        @endif

        @if($resultat->type_bon == 'Hospitalisation/Maternité' || $resultat->type_bon == 'Soins Dentaires')
        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="info-label">Affection</div>
                <div class="info-value">{{ $resultat->affection ?? 'N/A' }}</div>
            </div>
        </div>
        @endif

        @if(isset($resultat->dateentree) && isset($resultat->datesortie))
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="info-label">Date d'entrée</div>
                <div class="info-value">{{ date('d/m/Y', strtotime($resultat->dateentree)) }}</div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="info-label">Date de sortie</div>
                <div class="info-value">{{ date('d/m/Y', strtotime($resultat->datesortie)) }}</div>
            </div>
        </div>
        @endif

        @php
            $numero_bon = data_get($resultat, 'numordonnance')
                ?? data_get($resultat, 'numbon')
                ?? data_get($resultat, 'numero')
                ?? data_get($resultat, 'numpch')
                ?? data_get($resultat, 'numbonanal');
        @endphp

        <div class="row mt-3">
            <div class="col-md-12">
                <button onclick="imprimer_bon('{{ $resultat->type_bon }}', '{{ $numero_bon }}')"
                        class="btn btn-primary modern-btn-info">
                    <i class="ti ti-printer me-1"></i> Imprimer
                </button>

                @if($resultat->type_bon == 'Pharmacie')
                <button onclick="voir_details_pharmacie('{{ $numero_bon }}')"
                        class="btn btn-info modern-btn-info">
                    <i class="ti ti-list me-1"></i> Voir les médicaments
                </button>
                @endif
            </div>
        </div>
    </div>
    @endforeach
@endif

@if($info_assure)
<script>
    // Mettre à jour l'onglet informations assuré
    $('#info_assure_content').html(`
        <div class="info-detail-card">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <h5 class="text-success fw-bold">
                        <i class="ti ti-user me-2"></i>Informations de l'assuré
                    </h5>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="info-label">Nom et prénoms</div>
                    <div class="info-value">{{ $info_assure->nomassure }} {{ $info_assure->prenoms }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="info-label">Matricule</div>
                    <div class="info-value">{{ $info_assure->matricule }}</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="info-label">Date de naissance</div>
                    <div class="info-value">{{ date('d/m/Y', strtotime($info_assure->datenais)) }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="info-label">Sexe</div>
                    <div class="info-value">{{ $info_assure->sexe == 'M' ? 'Masculin' : 'Féminin' }}</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="info-label">Téléphone</div>
                    <div class="info-value">{{ $info_assure->telephone ?? 'N/A' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="info-label">Société</div>
                    <div class="info-value">{{ $info_assure->nomsoc ?? 'N/A' }}</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="info-label">Produit</div>
                    <div class="info-value">{{ $info_assure->libprod ?? 'N/A' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="info-label">Formule</div>
                    <div class="info-value">
                        @php
                            $libtarifbase = data_get($info_assure, 'libtarifbase');
                            $libtarifcompl = data_get($info_assure, 'libtarifcompl');
                        @endphp
                        {{ $libtarifbase ?? 'N/A' }}
                        @if($libtarifcompl)
                            + {{ $libtarifcompl }}
                        @endif
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="info-label">Statut</div>
                    <div class="info-value">
                        @php
                            $situation = data_get($info_assure, 'situation');
                        @endphp
                        @if($situation == 'A')
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-danger">Inactif</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="info-label">Date incorporation</div>
                    <div class="info-value">{{ date('d/m/Y', strtotime($info_assure->dateincorpo ?? $info_assure->datenais)) }}</div>
                </div>
            </div>
        </div>
    `);
</script>
@endif

@if(!empty($historique))
<script>
    // Mettre à jour l'onglet historique
    var historiqueHtml = `
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead style="background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%); color: white;">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Numéro</th>
                        <th>Prestataire</th>
                        <th>Montant</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>`;

    @foreach($historique as $item)
        historiqueHtml += `
            <tr>
                <td>{{ date('d/m/Y', strtotime($item->date)) }}</td>
                <td><span class="badge bg-info">{{ $item->type }}</span></td>
                <td><strong>{{ $item->numero }}</strong></td>
                <td>{{ $item->nompresta ?? 'N/A' }}</td>
                <td class="text-success fw-bold">{{ number_format($item->montant ?? 0, 0, ',', '.') }} FCFA</td>
                <td>
                    <button onclick="voir_details_bon('{{ $item->type }}', '{{ $item->numero }}')"
                            class="btn btn-sm btn-primary">
                        <i class="ti ti-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    @endforeach

    historiqueHtml += `
                </tbody>
            </table>
        </div>
    `;

    $('#historique_content').html(historiqueHtml);
</script>
@endif

<script>
function imprimer_bon(type, numero) {
    if(type === 'Pharmacie') {
        window.open('{{ URL("imprimer") }}/' + numero, '_blank');
    } else if(type === 'Analyse/Radio') {
        window.open('{{ URL("imprimer") }}/' + numero, '_blank');
    } else {
        window.open('{{ URL("imprimer") }}/' + numero, '_blank');
    }
}

function voir_details_pharmacie(numero) {
    // Implémenter l'affichage des détails des médicaments
    Swal.fire({
        title: 'Détails du bon de pharmacie',
        html: '<div class="text-center"><div class="spinner-border text-primary" role="status"></div></div>',
        showConfirmButton: false
    });

    $.ajax({
        url: '{{ URL("details_bon_pharmacie") }}',
        type: 'POST',
        data: {
            numero_bon: numero,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            Swal.fire({
                title: 'Médicaments prescrits',
                html: response,
                width: '800px',
                confirmButtonColor: '#3b82f6'
            });
        }
    });
}

function voir_details_bon(type, numero) {
    $('#numero_bon').val(numero);
    rechercher_information_bon();
}
</script>
