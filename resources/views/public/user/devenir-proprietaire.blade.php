@extends('public.layouts.app')

@section('title', 'Devenir propriétaire')

@push('styles')
<style>
    .proprietaire-container { max-width: 600px; margin: 0 auto; }
    .proprietaire-header {
        background: #d71514;
        color: white;
        padding: 2rem;
        border-radius: 16px;
        margin-bottom: 2rem;
        text-align: center;
    }
    .proprietaire-header h1 { margin: 0; font-size: 1.75rem; }
    .proprietaire-header p { margin: 0.5rem 0 0 0; opacity: 0.9; font-size: 0.95rem; }
    .proprietaire-card {
        background: white;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    .proprietaire-card h2 { margin: 0 0 1.25rem 0; color: #2d3748; font-size: 1.25rem; }
    .info-readonly {
        background: #f7fafc;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        color: #4a5568;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprietaire-container">
        <div class="proprietaire-header">
            <h1><i class="fas fa-store"></i> Devenir propriétaire</h1>
            <p>Complétez les informations ci-dessous pour créer votre espace loueur et mettre en location vos objets ou services.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="proprietaire-card">
            <h2><i class="fas fa-user"></i> Informations de votre profil (utilisées pour l'espace propriétaire)</h2>
            <div class="info-readonly"><strong>Nom :</strong> {{ $user->nom }} {{ $user->prenoms }}</div>
            <div class="info-readonly"><strong>Email :</strong> {{ $user->email }}</div>
            <div class="info-readonly"><strong>Téléphone :</strong> {{ $user->telephone ?? '-' }}</div>
            <p class="text-muted small mb-0">
                <a href="{{ route('public.user.profile') }}">Modifier mon profil</a> si besoin.
            </p>
        </div>

        <div class="proprietaire-card">
            <h2><i class="fas fa-building"></i> Informations de votre activité</h2>
            <form method="POST" action="{{ route('public.user.devenir-proprietaire.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Nom de la structure / activité *</label>
                    <input type="text"
                           name="nom_structure"
                           class="form-control @error('nom_structure') is-invalid @enderror"
                           value="{{ old('nom_structure') }}"
                           placeholder="Ex: Location Abidjan"
                           required>
                    @error('nom_structure')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Adresse *</label>
                    <textarea name="adresse"
                              class="form-control @error('adresse') is-invalid @enderror"
                              rows="3"
                              placeholder="Adresse de votre structure ou zone d'activité"
                              required>{{ old('adresse') }}</textarea>
                    @error('adresse')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <p class="text-muted small">Vous vous connecterez à l'espace propriétaire avec le même email et mot de passe que votre compte client.</p>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Créer mon espace propriétaire
                    </button>
                    <a href="{{ route('public.user.dashboard') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
