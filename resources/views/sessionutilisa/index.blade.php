@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <span class="alert-icon text-success me-2">
                            <i class="ti ti-check ti-xs"></i>
                        </span>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="ti ti-users me-2"></i>
                            Liste des sessions utilisateurs
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="ti ti-search"></i>
                                    </span>
                                    <input type="text" id="searchInput" class="form-control" placeholder="Rechercher...">
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-striped" id="sessionsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="sortable" data-sort="nomuser">Utilisateur <i class="ti ti-arrows-sort"></i></th>
                                        <th class="sortable" data-sort="date">Date <i class="ti ti-arrows-sort"></i></th>
                                        <th class="sortable" data-sort="heure">Heure <i class="ti ti-arrows-sort"></i></th>
                                        <th class="sortable" data-sort="nompresta">Prestataire <i class="ti ti-arrows-sort"></i></th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sessions as $session)
                                        <tr>
                                            <td>{{ $session->nomuser }}</td>
                                            <td>{{ $session->date }}</td>
                                            <td>{{ $session->heure }}</td>
                                            <td>{{ $session->nompresta }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('sessions.show', ['login' => $session->login, 'date' => $session->date]) }}" 
                                                       class="btn btn-sm btn-info" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Voir les détails">
                                                        <i class="ti ti-eye">Afficher</i>
                                                    </a>
                                                    <form action="{{ route('sessions.destroy', ['login' => $session->login, 'date' => $session->date]) }}" 
                                                          method="POST" 
                                                          style="display: inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-danger" 
                                                                data-bs-toggle="tooltip"
                                                                title="Désactiver la session"
                                                                onclick="return confirm('Êtes-vous sûr de vouloir désactiver cette session ?')">
                                                            <i class="ti ti-trash">Fermer la session</i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation des tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });

            // Fonction de recherche
            const searchInput = document.getElementById('searchInput');
            const table = document.getElementById('sessionsTable');
            const tbody = table.querySelector('tbody');

            let searchTimeout;
            searchInput.addEventListener('keyup', function() {
                clearTimeout(searchTimeout);
                const searchTerm = this.value;
                
                // Attendre 300ms après la dernière frappe avant d'envoyer la requête
                searchTimeout = setTimeout(() => {
                    // Afficher un indicateur de chargement
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div></td></tr>';
                    
                    // Faire la requête AJAX
                    fetch({{ route('sessions.search') }}?query=${encodeURIComponent(searchTerm)})
                        .then(response => response.text())
                        .then(html => {
                            // Mettre à jour le tableau avec les nouveaux résultats
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            const newTbody = doc.querySelector('#sessionsTable tbody');
                            
                            // Remplacer le code prestataire par le nom du prestataire
                            const rows = newTbody.querySelectorAll('tr');
                            rows.forEach(row => {
                                const prestataireCell = row.querySelector('td:nth-child(4)');
                                if (prestataireCell) {
                                    const prestataireName = prestataireCell.getAttribute('data-prestataire-name');
                                    if (prestataireName) {
                                        prestataireCell.textContent = prestataireName;
                                    }
                                }
                            });
                            
                            tbody.innerHTML = newTbody.innerHTML;
                            
                            // Réinitialiser les tooltips
                            tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                            tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                                return new bootstrap.Tooltip(tooltipTriggerEl);
                            });
                        })
                        .catch(error => {
                            console.error('Erreur lors de la recherche:', error);
                            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Une erreur est survenue lors de la recherche</td></tr>';
                        });
                }, 300);
            });

            // Fonction de tri
            const headers = document.querySelectorAll('th.sortable');
            headers.forEach(header => {
                header.addEventListener('click', function() {
                    const sortBy = this.dataset.sort;
                    const tbody = this.closest('table').querySelector('tbody');
                    const rows = Array.from(tbody.querySelectorAll('tr'));
                    
                    const sortedRows = rows.sort((a, b) => {
                        const aValue = a.querySelector(td:nth-child(${Array.from(this.parentNode.children).indexOf(this) + 1})).textContent;
                        const bValue = b.querySelector(td:nth-child(${Array.from(this.parentNode.children).indexOf(this) + 1})).textContent;
                        
                        return aValue.localeCompare(bValue);
                    });
                    
                    tbody.innerHTML = '';
                    sortedRows.forEach(row => tbody.appendChild(row));
                });
            });
        });
    </script>
    @endpush

    @push('styles')
    <style>
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: none;
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            border-bottom: 1px solid rgba(0,0,0,.125);
        }
        
        .table th {
            font-weight: 600;
            background-color: #f8f9fa;
        }
        
        .sortable {
            cursor: pointer;
        }
        
        .sortable:hover {
            background-color: #e9ecef;
        }
        
        .btn-group .btn {
            margin: 0 2px;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(0,0,0,.075);
        }
    </style>
    @endpush
@endsection