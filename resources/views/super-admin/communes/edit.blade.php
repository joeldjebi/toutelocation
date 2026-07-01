@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-map-marker-alt"></i> Modifier la commune</h1>
    <a href="{{ route('super-admin.communes.index') }}" class="btn btn-secondary">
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
                <h6 class="m-0 font-weight-bold text-primary">Informations de la commune</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('super-admin.communes.update', $commune) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nom"><strong>Nom de la commune <span class="text-danger">*</span></strong></label>
                        <input type="text" 
                               class="form-control @error('nom') is-invalid @enderror" 
                               id="nom" 
                               name="nom" 
                               value="{{ old('nom', $commune->nom) }}" 
                               required 
                               maxlength="255"
                               placeholder="Ex: Cocody, Yopougon, etc.">
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="ville_id"><strong>Ville <span class="text-danger">*</span></strong></label>
                        <select class="form-control @error('ville_id') is-invalid @enderror" 
                                id="ville_id" 
                                name="ville_id" 
                                required>
                            <option value="">Sélectionner une ville</option>
                            @foreach($villes as $ville)
                                <option value="{{ $ville->id }}" {{ old('ville_id', $commune->ville_id) == $ville->id ? 'selected' : '' }}>
                                    {{ $ville->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('ville_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Le nom de la commune doit être unique dans la ville sélectionnée.</small>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('super-admin.communes.index') }}" class="btn btn-secondary">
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
                <p><strong>Nombre d'objets :</strong> {{ $commune->objets()->count() }}</p>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Modifiez les informations de la commune.
                </p>
                <p class="text-muted">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Le nom de la commune doit être unique dans la ville sélectionnée.
                </p>
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
