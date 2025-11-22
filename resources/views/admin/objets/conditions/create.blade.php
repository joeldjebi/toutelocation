@include('admin.layouts.header')

<h1 class="h3 mb-4 text-gray-800">Ajouter une condition</h1>
<p class="text-muted">Objet : <strong>{{ $objet->nom }}</strong></p>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Nouvelle condition</h6>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.objets.conditions.store', $objet) }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Titre de la condition *</label>
                <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror" 
                       value="{{ old('titre') }}" required placeholder="Ex: Pièce d'identité requise">
                @error('titre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                          rows="4" placeholder="Détails de la condition...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Ordre d'affichage</label>
                        <input type="number" name="ordre" class="form-control @error('ordre') is-invalid @enderror" 
                               value="{{ old('ordre') }}" min="0" placeholder="Laisser vide pour ajouter à la fin">
                        @error('ordre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Détermine l'ordre d'affichage des conditions</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div class="form-check mt-2">
                            <input type="checkbox" name="obligatoire" id="obligatoire" 
                                   class="form-check-input" {{ old('obligatoire', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="obligatoire">
                                Condition obligatoire
                            </label>
                        </div>
                        <small class="form-text text-muted">Si coché, la condition est obligatoire pour la location</small>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
                <a href="{{ route('admin.objets.conditions.index', $objet) }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@include('admin.layouts.footer')

