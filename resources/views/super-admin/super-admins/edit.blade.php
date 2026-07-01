@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user-shield"></i> Modifier le super admin</h1>
    <a href="{{ route('super-admin.super-admins.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations du super admin</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('super-admin.super-admins.update', $superAdmin) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nom"><strong>Nom <span class="text-danger">*</span></strong></label>
                        <input type="text" 
                               class="form-control @error('nom') is-invalid @enderror" 
                               id="nom" 
                               name="nom" 
                               value="{{ old('nom', $superAdmin->nom) }}" 
                               required 
                               maxlength="255"
                               placeholder="Ex: Djebi">
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="prenoms"><strong>Prénom(s) <span class="text-danger">*</span></strong></label>
                        <input type="text" 
                               class="form-control @error('prenoms') is-invalid @enderror" 
                               id="prenoms" 
                               name="prenoms" 
                               value="{{ old('prenoms', $superAdmin->prenoms) }}" 
                               required 
                               maxlength="255"
                               placeholder="Ex: Jo">
                        @error('prenoms')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email"><strong>Email <span class="text-danger">*</span></strong></label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $superAdmin->email) }}" 
                               required 
                               maxlength="255"
                               placeholder="Ex: admin@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">L'email doit être unique.</small>
                    </div>

                    <div class="form-group">
                        <label for="role"><strong>Rôle <span class="text-danger">*</span></strong></label>
                        <select class="form-control @error('role') is-invalid @enderror" 
                                id="role" 
                                name="role" 
                                required>
                            <option value="">Sélectionner un rôle</option>
                            <option value="super_admin" {{ old('role', $superAdmin->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                            <option value="moderateur" {{ old('role', $superAdmin->role) == 'moderateur' ? 'selected' : '' }}>Modérateur</option>
                            <option value="auditeur" {{ old('role', $superAdmin->role) == 'auditeur' ? 'selected' : '' }}>Auditeur</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            <strong>Super Admin :</strong> Accès complet<br>
                            <strong>Modérateur :</strong> Gestion des contenus et modération<br>
                            <strong>Auditeur :</strong> Consultation uniquement
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="password"><strong>Nouveau mot de passe</strong></label>
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               minlength="8"
                               placeholder="Laisser vide pour ne pas modifier">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Laissez vide si vous ne souhaitez pas modifier le mot de passe.</small>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation"><strong>Confirmer le nouveau mot de passe</strong></label>
                        <input type="password" 
                               class="form-control" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               minlength="8"
                               placeholder="Répétez le nouveau mot de passe">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('super-admin.super-admins.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Modifiez les informations du super admin.
                </p>
                <p class="text-muted">
                    <i class="fas fa-exclamation-triangle"></i> 
                    L'email doit être unique. Le mot de passe est optionnel lors de la modification.
                </p>
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
