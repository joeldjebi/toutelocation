@include('admin.layouts.header')

<style>
    .profile-container {
        max-width: 900px;
        margin: 0 auto;
    }
    .profile-header {
        background: #d71514;
        color: white;
        padding: 2rem;
        border-radius: 8px;
        margin-bottom: 2rem;
        text-align: center;
    }
    .profile-header h1 {
        margin: 0;
        font-size: 2rem;
    }
    .profile-card {
        background: white;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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

<div class="container-fluid">
    <div class="profile-container">
        <div class="profile-header">
            <h1><i class="fas fa-user-circle"></i> Mon profil</h1>
            <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">Gérez vos informations personnelles</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="profile-card">
            <h2><i class="fas fa-user"></i> Informations personnelles</h2>
            
            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nom *</label>
                        <input type="text"
                               name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $admin->nom) }}"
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
                               value="{{ old('prenoms', $admin->prenoms) }}"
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
                           value="{{ old('email', $admin->email) }}"
                           required>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Téléphone mobile *</label>
                    <input type="tel"
                           name="mobile"
                           class="form-control @error('mobile') is-invalid @enderror"
                           value="{{ old('mobile', $admin->mobile) }}"
                           required>
                    @error('mobile')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nom de la structure *</label>
                    <input type="text"
                           name="nom_structure"
                           class="form-control @error('nom_structure') is-invalid @enderror"
                           value="{{ old('nom_structure', $admin->nom_structure) }}"
                           required>
                    @error('nom_structure')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Adresse *</label>
                    <textarea name="adresse"
                              class="form-control @error('adresse') is-invalid @enderror"
                              rows="3"
                              required>{{ old('adresse', $admin->adresse) }}</textarea>
                    @error('adresse')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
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
            <a href="{{ route('admin.profile.change-password') }}" class="btn btn-primary">
                <i class="fas fa-key"></i> Changer mon mot de passe
            </a>
        </div>
    </div>
</div>

@include('admin.layouts.footer')

