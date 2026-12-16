@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Nouvelle Session</h3>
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

                    <form action="{{ route('sessions.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="login">Utilisateur</label>
                                    <select name="login" id="login" class="form-control @error('login') is-invalid @enderror" required>
                                        <option value="">Sélectionnez un utilisateur</option>
                                        @foreach($utilisateurs as $utilisateur)
                                            <option value="{{ $utilisateur->username }}" {{ old('login') == $utilisateur->username ? 'selected' : '' }}>
                                                {{ $utilisateur->nomuser }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('login')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">Date</label>
                                    <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" 
                                           value="{{ old('date') }}" required>
                                    @error('date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="heure">Heure</label>
                                    <input type="time" name="heure" id="heure" class="form-control @error('heure') is-invalid @enderror" 
                                           value="{{ old('heure') }}" required>
                                    @error('heure')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="codpresta">Prestataire</label>
                                    <select name="codpresta" id="codpresta" class="form-control @error('codpresta') is-invalid @enderror" required>
                                        <option value="">Sélectionnez un prestataire</option>
                                        @foreach($prestataires as $prestataire)
                                            <option value="{{ $prestataire->codpresta }}" {{ old('codpresta') == $prestataire->codpresta ? 'selected' : '' }}>
                                                {{ $prestataire->nompresta }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('codpresta')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 