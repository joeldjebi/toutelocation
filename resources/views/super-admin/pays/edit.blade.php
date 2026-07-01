@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-globe"></i> Modifier le pays</h1>
    <a href="{{ route('super-admin.pays.index') }}" class="btn btn-secondary">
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
                <h6 class="m-0 font-weight-bold text-primary">Informations du pays</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('super-admin.pays.update', $pays) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nom"><strong>Nom du pays <span class="text-danger">*</span></strong></label>
                        <input type="text" 
                               class="form-control @error('nom') is-invalid @enderror" 
                               id="nom" 
                               name="nom" 
                               value="{{ old('nom', $pays->nom) }}" 
                               required 
                               maxlength="255"
                               placeholder="Ex: Côte d'Ivoire, France, etc.">
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Le nom doit être unique.</small>
                    </div>

                    <div class="form-group">
                        <label for="code"><strong>Code ISO</strong></label>
                        <input type="text" 
                               class="form-control @error('code') is-invalid @enderror" 
                               id="code" 
                               name="code" 
                               value="{{ old('code', $pays->code) }}" 
                               maxlength="10"
                               placeholder="Ex: CI, FR, etc.">
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Code ISO du pays (optionnel, max 10 caractères).</small>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('super-admin.pays.index') }}" class="btn btn-secondary">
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
                <p><strong>Nombre de villes :</strong> {{ $pays->villes()->count() }}</p>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Modifiez les informations du pays.
                </p>
                <p class="text-muted">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Le nom du pays doit être unique.
                </p>
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
