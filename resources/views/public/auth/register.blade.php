@extends('public.layouts.app')

@section('title', 'Inscription')

@push('styles')
<style>
    .auth-container {
        max-width: 500px;
        margin: 2rem auto;
    }
    .auth-card {
        background: white;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .auth-header {
        text-align: center;
        margin-bottom: 1.25rem;
    }
    .auth-logo {
        margin-bottom: 1rem;
    }
    .auth-logo img {
        height: 45px;
        width: auto;
        object-fit: contain;
    }
    .auth-header h1 {
        font-size: 22px;
        color: #2d3748;
        margin-bottom: 0.25rem;
    }
    .auth-header p {
        color: #718096;
        font-size: 13px;
    }
    .auth-footer {
        text-align: center;
        margin-top: 1.125rem;
        padding-top: 1.125rem;
        border-top: 1px solid #e2e8f0;
    }
    .auth-footer a {
        color: #d71514;
        text-decoration: none;
        font-weight: 500;
        font-size: 13px;
    }
    .auth-footer p {
        font-size: 13px;
        color: #718096;
    }
    .auth-footer a:hover {
        text-decoration: underline;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }
    .form-group {
        margin-bottom: 14px;
    }
    .form-label {
        font-size: 13px;
        margin-bottom: 5px;
    }
    .form-control {
        padding: 8px 12px;
        font-size: 13px;
        border-radius: 6px;
    }
    .text-danger {
        font-size: 12px;
        margin-top: 4px;
    }
    .btn {
        padding: 10px;
        font-size: 14px;
        border-radius: 6px;
    }
    .btn i {
        margin-right: 0.5rem;
    }
    small {
        font-size: 12px;
    }
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1><i class="fas fa-user-plus"></i> Inscription</h1>
                <p>Créez votre compte pour faciliter vos réservations</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('public.auth.register') }}">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nom *</label>
                        <input type="text"
                               name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}"
                               required
                               autofocus>
                        @error('nom')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Prénoms *</label>
                        <input type="text"
                               name="prenoms"
                               class="form-control @error('prenoms') is-invalid @enderror"
                               value="{{ old('prenoms') }}"
                               required>
                        @error('prenoms')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           required>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Téléphone *</label>
                    <input type="tel"
                           name="telephone"
                           class="form-control @error('telephone') is-invalid @enderror"
                           value="{{ old('telephone') }}"
                           required>
                    @error('telephone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" id="ville-commune-wrapper" data-communes-url="{{ url('objets/villes') }}">
                    <label class="form-label">Ville</label>
                    <select name="ville_id"
                            id="ville_id"
                            class="form-control @error('ville_id') is-invalid @enderror">
                        <option value="">— Choisir une ville —</option>
                        @foreach($villes as $ville)
                            <option value="{{ $ville->id }}" {{ old('ville_id') == $ville->id ? 'selected' : '' }}>
                                {{ $ville->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('ville_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" id="commune-wrapper" style="{{ old('ville_id') ? '' : 'display: none;' }}">
                    <label class="form-label">Commune</label>
                    <select name="commune_id"
                            id="commune_id"
                            class="form-control @error('commune_id') is-invalid @enderror">
                        <option value="">— Choisir une commune —</option>
                        @if(old('ville_id'))
                            @php
                                $communesOld = \App\Models\Commune::where('ville_id', old('ville_id'))->orderBy('nom')->get();
                            @endphp
                            @foreach($communesOld as $commune)
                                <option value="{{ $commune->id }}" {{ old('commune_id') == $commune->id ? 'selected' : '' }}>
                                    {{ $commune->nom }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('commune_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Mot de passe *</label>
                    <input type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required>
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    <small style="color: #718096; margin-top: 0.25rem; display: block;">
                        Le mot de passe doit contenir au moins 8 caractères
                    </small>
                </div>

                <div class="form-group">
                    <label class="form-label">Confirmer le mot de passe *</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-user-plus"></i> Créer mon compte
                </button>
            </form>

            <div class="auth-footer">
                <p>Vous avez déjà un compte ?
                    <a href="{{ route('public.auth.login') }}">Se connecter</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var villeSelect = document.getElementById('ville_id');
    var communeSelect = document.getElementById('commune_id');
    var communeWrapper = document.getElementById('commune-wrapper');
    var baseUrl = document.getElementById('ville-commune-wrapper').getAttribute('data-communes-url');

    if (!villeSelect || !communeSelect) return;

    villeSelect.addEventListener('change', function() {
        var villeId = this.value;
        communeSelect.innerHTML = '<option value="">— Choisir une commune —</option>';
        communeSelect.disabled = true;

        if (!villeId) {
            communeWrapper.style.display = 'none';
            return;
        }

        communeWrapper.style.display = 'block';
        fetch(baseUrl + '/' + villeId + '/communes', {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function(r) { return r.json(); })
            .then(function(communes) {
                communes.forEach(function(c) {
                    var opt = document.createElement('option');
                    opt.value = c.id;
                    opt.textContent = c.nom;
                    communeSelect.appendChild(opt);
                });
                communeSelect.disabled = false;
            })
            .catch(function() {
                communeSelect.disabled = false;
            });
    });
})();
</script>
@endpush

