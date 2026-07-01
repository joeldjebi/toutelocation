@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-city"></i> Modifier la ville</h1>
    <a href="{{ route('super-admin.villes.index') }}" class="btn btn-secondary">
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
                <h6 class="m-0 font-weight-bold text-primary">Informations de la ville</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('super-admin.villes.update', $ville) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="pays_id"><strong>Pays</strong></label>
                        <select class="form-control @error('pays_id') is-invalid @enderror" 
                                id="pays_id" 
                                name="pays_id">
                            <option value="">Sélectionner un pays</option>
                            @foreach($pays as $paysItem)
                                <option value="{{ $paysItem->id }}" {{ old('pays_id', $ville->pays_id) == $paysItem->id ? 'selected' : '' }}>
                                    {{ $paysItem->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('pays_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nom"><strong>Nom de la ville <span class="text-danger">*</span></strong></label>
                        <input type="text" 
                               class="form-control @error('nom') is-invalid @enderror" 
                               id="nom" 
                               name="nom" 
                               value="{{ old('nom', $ville->nom) }}" 
                               required 
                               maxlength="255"
                               placeholder="Ex: Abidjan, Yamoussoukro, etc.">
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Le nom doit être unique.</small>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('super-admin.villes.index') }}" class="btn btn-secondary">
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
                <p><strong>Nombre de communes :</strong> {{ $ville->communes()->count() }}</p>
                <p><strong>Nombre d'objets :</strong> {{ $ville->objets()->count() }}</p>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Modifiez les informations de la ville.
                </p>
                <p class="text-muted">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Le nom de la ville doit être unique.
                </p>
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
