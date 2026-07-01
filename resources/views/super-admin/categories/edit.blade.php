@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tags"></i> Modifier la catégorie</h1>
    <a href="{{ route('super-admin.categories.index') }}" class="btn btn-secondary">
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
                <h6 class="m-0 font-weight-bold text-primary">Informations de la catégorie</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('super-admin.categories.update', $category) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nom"><strong>Nom de la catégorie <span class="text-danger">*</span></strong></label>
                        <input type="text" 
                               class="form-control @error('nom') is-invalid @enderror" 
                               id="nom" 
                               name="nom" 
                               value="{{ old('nom', $category->nom) }}" 
                               required 
                               maxlength="255"
                               placeholder="Ex: Électronique, Mobilier, etc.">
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Le nom doit être unique.</small>
                    </div>

                    <div class="form-group">
                        <label for="description"><strong>Description</strong></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="5" 
                                  maxlength="1000"
                                  placeholder="Décrivez cette catégorie...">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Description optionnelle de la catégorie (max 1000 caractères).</small>
                    </div>

                    <div class="form-group">
                        <label for="image"><strong>Image</strong></label>
                        @if($category->image)
                            <div class="mb-2">
                                <img src="{{ asset($category->image) }}" alt="{{ $category->nom }}" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                <p class="text-muted small mt-1">Image actuelle</p>
                            </div>
                        @endif
                        <input type="file" 
                               class="form-control @error('image') is-invalid @enderror" 
                               id="image" 
                               name="image" 
                               accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Taille maximale : 2MB. Formats acceptés : JPG, PNG, WEBP. Laissez vide pour conserver l'image actuelle.</small>
                        <div id="image-preview" class="mt-2" style="display: none;">
                            <img id="preview-img" src="" alt="Aperçu" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                            <p class="text-muted small mt-1">Nouvelle image</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('super-admin.categories.index') }}" class="btn btn-secondary">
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
                <p><strong>Nombre d'objets :</strong> {{ $category->objets()->count() }}</p>
                <p><strong>Objets disponibles :</strong> {{ $category->objets()->where('disponible', true)->count() }}</p>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Modifiez les informations de la catégorie.
                </p>
                <p class="text-muted">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Le nom de la catégorie doit être unique.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
// Aperçu de l'image avant upload
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});
</script>

@include('super-admin.layouts.footer')
