@extends('public.layouts.app')

@section('title', 'Mon profil')

@push('styles')
<style>
    .profile-container {
        max-width: 800px;
        margin: 0 auto;
    }
    .profile-header {
        background: #d71514;
        color: white;
        padding: 2rem;
        border-radius: 16px;
        margin-bottom: 2rem;
        text-align: center;
    }
    .profile-header h1 {
        margin: 0;
        font-size: 2rem;
    }
    .profile-card {
        background: white;
        padding: 2.5rem;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    .profile-card h2 {
        margin: 0 0 1.5rem 0;
        color: #2d3748;
        font-size: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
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
    <div class="profile-container">
        <div class="profile-header">
            <h1><i class="fas fa-user-circle"></i> Mon profil</h1>
            <p>Gérez vos informations personnelles</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="profile-card">
            <h2><i class="fas fa-user"></i> Informations personnelles</h2>

            <form method="POST" action="{{ route('public.user.profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nom *</label>
                        <input type="text"
                               name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $user->nom) }}"
                               required>
                        @error('nom')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Prénoms *</label>
                        <input type="text"
                               name="prenoms"
                               class="form-control @error('prenoms') is-invalid @enderror"
                               value="{{ old('prenoms', $user->prenoms) }}"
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
                           value="{{ old('email', $user->email) }}"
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
                           value="{{ old('telephone', $user->telephone) }}"
                           required>
                    @error('telephone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                @if($user->admin)
                <div class="form-group">
                    <label class="form-label">Modèle économique</label>
                    @if(($proprietairePeutChangerModeleEco ?? false) && !($hasDemandeActiveModeleEco ?? false))
                    <select name="modele_economique"
                            id="modele_economique_select"
                            class="form-control @error('modele_economique') is-invalid @enderror"
                            required>
                        @php $modeleCourant = old('modele_economique', $user->admin->modele_economique ?? 'commission_prepayee'); @endphp
                        @foreach(($modelesEconomiques ?? collect()) as $m)
                            <option value="{{ $m->code }}"
                                    data-description="{{ $m->description }}"
                                    data-ui-class="{{ $m->ui_class }}"
                                    {{ $modeleCourant === $m->code ? 'selected' : '' }}>
                                {{ $m->nom }}
                            </option>
                        @endforeach
                    </select>
                    <div id="modele_economique_message" class="alert mt-2 mb-0" role="alert" style="font-size: 0.9rem;">
                        {{-- Rempli par JS selon la sélection --}}
                    </div>
                    <small class="form-text text-muted">Vous pouvez modifier votre modèle économique si la plateforme l'autorise.</small>
                    @error('modele_economique')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    @else
                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $user->admin->modele_economique === 'commission_prepayee' ? 'Commission prépayée' : ($user->admin->modele_economique === 'paiement_client' ? 'Paiement client' : ($user->admin->modele_economique ?? '—')) }}"
                           readonly
                           disabled>
                    @if($hasDemandeActiveModeleEco ?? false)
                        <small class="form-text text-muted">Vous ne pouvez pas changer votre modèle économique tant qu'une demande est en attente ou en cours.</small>
                    @else
                        <small class="form-text text-muted">Le changement de modèle économique est géré par l'équipe.</small>
                    @endif
                    @endif
                </div>
                @endif

                @php
                    $currentVilleId = old('ville_id', $user->ville_id);
                    $currentCommuneId = old('commune_id', $user->commune_id);
                @endphp
                <div class="form-group" id="ville-commune-wrapper" data-communes-url="{{ url('objets/villes') }}">
                    <label class="form-label">Ville</label>
                    <select name="ville_id"
                            id="ville_id"
                            class="form-control @error('ville_id') is-invalid @enderror">
                        <option value="">— Choisir une ville —</option>
                        @foreach($villes as $ville)
                            <option value="{{ $ville->id }}" {{ $currentVilleId == $ville->id ? 'selected' : '' }}>
                                {{ $ville->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('ville_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" id="commune-wrapper" style="{{ $currentVilleId ? '' : 'display: none;' }}">
                    <label class="form-label">Commune</label>
                    <select name="commune_id"
                            id="commune_id"
                            class="form-control @error('commune_id') is-invalid @enderror">
                        <option value="">— Choisir une commune —</option>
                        @if($currentVilleId)
                            @php
                                $communesList = \App\Models\Commune::where('ville_id', $currentVilleId)->orderBy('nom')->get();
                            @endphp
                            @foreach($communesList as $commune)
                                <option value="{{ $commune->id }}" {{ $currentCommuneId == $commune->id ? 'selected' : '' }}>
                                    {{ $commune->nom }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('commune_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                    <a href="{{ route('public.user.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </form>
        </div>

        <div class="profile-card">
            <h2><i class="fas fa-lock"></i> Sécurité</h2>
            <p style="color: #718096; margin-bottom: 1.5rem;">
                Changez votre mot de passe pour sécuriser votre compte.
            </p>
            <a href="{{ route('public.user.change-password') }}" class="btn btn-primary">
                <i class="fas fa-key"></i> Changer mon mot de passe
            </a>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <a href="{{ route('public.user.dashboard') }}" class="btn btn-secondary" style="flex: 1;">
                <i class="fas fa-home"></i> Tableau de bord
            </a>
            <a href="{{ route('public.user.reservations') }}" class="btn btn-secondary" style="flex: 1;">
                <i class="fas fa-calendar-check"></i> Mes réservations
            </a>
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
    var wrapper = document.getElementById('ville-commune-wrapper');
    if (!wrapper) return;
    var baseUrl = wrapper.getAttribute('data-communes-url');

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

(function() {
    var select = document.getElementById('modele_economique_select');
    var messageEl = document.getElementById('modele_economique_message');
    if (!select || !messageEl) return;
    function updateMessage() {
        var opt = select.options[select.selectedIndex];
        if (!opt) return;
        var text = opt.getAttribute('data-description') || '';
        var cls = opt.getAttribute('data-ui-class') || 'alert-info';

        if (text.trim()) {
            messageEl.textContent = text;
            messageEl.className = 'alert mt-2 mb-0 ' + cls;
            messageEl.style.display = '';
        } else {
            messageEl.style.display = 'none';
        }
    }
    select.addEventListener('change', updateMessage);
    updateMessage();
})();
</script>
@endpush

