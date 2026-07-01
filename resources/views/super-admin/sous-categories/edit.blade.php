@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tags"></i> Modifier la sous-catégorie</h1>
    <a href="{{ route('super-admin.sous-categories.index') }}" class="btn btn-secondary">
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
                <h6 class="m-0 font-weight-bold text-primary">Informations de la sous-catégorie</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('super-admin.sous-categories.update', $sousCategorie) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="categorie_id"><strong>Catégorie <span class="text-danger">*</span></strong></label>
                        <select class="form-control @error('categorie_id') is-invalid @enderror"
                                id="categorie_id"
                                name="categorie_id"
                                required>
                            <option value="">Sélectionner une catégorie</option>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}" {{ old('categorie_id', $sousCategorie->categorie_id) == $categorie->id ? 'selected' : '' }}>
                                    {{ $categorie->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('categorie_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nom"><strong>Nom de la sous-catégorie <span class="text-danger">*</span></strong></label>
                        <input type="text"
                               class="form-control @error('nom') is-invalid @enderror"
                               id="nom"
                               name="nom"
                               value="{{ old('nom', $sousCategorie->nom) }}"
                               required
                               maxlength="255"
                               placeholder="Ex: Smartphones, Tables, etc.">
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Le nom doit être unique dans la catégorie sélectionnée.</small>
                    </div>

                    <div class="form-group">
                        <label for="description"><strong>Description</strong></label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description"
                                  name="description"
                                  rows="5"
                                  maxlength="1000"
                                  placeholder="Décrivez cette sous-catégorie...">{{ old('description', $sousCategorie->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Description optionnelle de la sous-catégorie (max 1000 caractères).</small>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('super-admin.sous-categories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
            </div>
            <div class="card-body">
                <p><strong>Nombre d'objets :</strong> {{ $sousCategorie->objets()->count() }}</p>
                <p><strong>Objets disponibles :</strong> {{ $sousCategorie->objets()->where('disponible', true)->count() }}</p>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i>
                    Modifiez les informations de la sous-catégorie.
                </p>
                <p class="text-muted">
                    <i class="fas fa-exclamation-triangle"></i>
                    Le nom de la sous-catégorie doit être unique dans la catégorie sélectionnée.
                </p>
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
