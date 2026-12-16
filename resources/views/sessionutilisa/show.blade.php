@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Détails de la Session</h3>
                    <div class="card-tools">
                        <a href="{{ route('sessions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Utilisateur</label>
                                <p class="form-control-static">{{ $session->nomuser }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Date</label>
                                <p class="form-control-static">{{ $session->date }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Heure</label>
                                <p class="form-control-static">{{ $session->heure }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Prestataire</label>
                                <p class="form-control-static">{{ $session->codpresta }}</p>
                            </div>
                        </div>
                    </div>


                    <div class="row mt-4">
                        <div class="col-12">
                            <!--<a href="{{ route('sessions.edit', ['login' => $session->login, 'date' => $session->date]) }}" -->
                            <!--   class="btn btn-primary">-->
                            <!--    <i class="fas fa-edit"></i> Modifier-->
                            <!--</a>-->
                            <form action="{{ route('sessions.destroy', ['login' => $session->login, 'date' => $session->date]) }}" 
                                  method="POST" 
                                  style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette session ?')">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 