@php
    // Vue de changement de mot de passe obligatoire
@endphp
<x-head />
<style>
    body {
        min-height: 100vh;
        margin: 0;
        font-family: 'Inter', 'Segoe UI', 'Roboto', Arial, sans-serif;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .change-mdp-card {
        width: 100%;
        max-width: 420px;
        background: #fff;
        border-radius: 22px;
        box-shadow: 0 12px 40px rgba(44,62,80,0.13);
        padding: 2.2rem 2rem 2rem 2rem;
        margin: 2rem 0;
        border: 1.5px solid #fbeee0;
        animation: growIn 0.7s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    @keyframes growIn {
        0% { transform: scale(0.92) translateY(30px); opacity: 0; }
        100% { transform: scale(1) translateY(0); opacity: 1; }
    }
    .change-mdp-title {
        font-size: 1.3rem;
        font-weight: 800;
        color: #c0392b;
        margin-bottom: 0.5rem;
        text-align: center;
    }
    .change-mdp-desc {
        color: #2d2d44;
        margin-bottom: 1.5rem;
        font-size: 1.01rem;
        text-align: center;
    }
    .form-label {
        font-weight: 700;
        color: #212529;
        font-size: 0.97rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .form-control {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.8rem 1rem;
        font-size: 0.97rem;
        margin-bottom: 1.1rem;
        background: #f8fafc;
    }
    .form-control:focus {
        border-color: #c0392b;
        box-shadow: 0 0 0 4px rgba(192,57,43,0.10);
        background: #fff;
    }
    .btn {
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: none;
        background: linear-gradient(135deg, #c0392b 0%, #e17055 100%);
        color: #fff;
        box-shadow: 0 4px 16px rgba(192,57,43,0.10);
    }
    .btn:hover {
        background: linear-gradient(135deg, #a93226 0%, #fdcb6e 100%);
        color: #fff;
        transform: translateY(-2px);
    }
    .alert-info {
        background: #e3f7fc;
        color: #073460;
        border-left: 6px solid #17a2b8;
        border-radius: 6px;
        padding: 12px 18px;
        margin-bottom: 1.2rem;
        font-size: 1rem;
        text-align: center;
    }
    .alert-success {
        background: #eafaf1;
        color: #218838;
        border-left: 6px solid #28a745;
        border-radius: 6px;
        padding: 12px 18px;
        margin-bottom: 1.2rem;
        font-size: 1rem;
        text-align: center;
    }
    .alert-danger {
        background: #fbeee0;
        color: #c0392b;
        border-left: 6px solid #c0392b;
        border-radius: 6px;
        padding: 12px 18px;
        margin-bottom: 1.2rem;
        font-size: 1rem;
        text-align: center;
    }
</style>

<div class="change-mdp-card">
    <div class="change-mdp-title">Changement de mot de passe</div>
    <div class="change-mdp-desc">Pour des raisons de sécurité, vous devez choisir un nouveau mot de passe avant de continuer.</div>
    @if(session('info'))
        <div class="alert-info">{!! session('info') !!}</div>
    @endif
    @if(session('success'))
        <div class="alert-success">{!! session('success') !!}</div>
    @endif
    @if(session('erreur'))
        <div class="alert-danger">{!! session('erreur') !!}</div>
    @endif
    <form method="POST" action="{{ route('changer_mot_de_passe_action') }}">
        @csrf
        <label class="form-label" for="nouveau_mdp">Nouveau mot de passe</label>
        <input type="password" class="form-control" id="nouveau_mdp" name="nouveau_mdp" required minlength="4" placeholder="Nouveau mot de passe">
        <label class="form-label" for="nouveau_mdp_confirmation">Confirmer le mot de passe</label>
        <input type="password" class="form-control" id="nouveau_mdp_confirmation" name="nouveau_mdp_confirmation" required minlength="4" placeholder="Confirmez le mot de passe">
        <button type="submit" class="btn w-100">Valider</button>
    </form>
</div>
