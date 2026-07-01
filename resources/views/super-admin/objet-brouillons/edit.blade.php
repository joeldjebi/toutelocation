@include('super-admin.layouts.header')

<h1 class="h3 mb-4 text-gray-800">Modifier le brouillon</h1>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Modification du brouillon</h6>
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

        <form action="{{ route('super-admin.objet-brouillons.update', $objetBrouillon) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Section 0: Attribution --}}
            <div class="card border-left-secondary mb-4">
                <div class="card-header bg-light py-2">
                    <h6 class="m-0 font-weight-bold text-secondary">
                        <i class="fas fa-user-tie"></i> Attribution
                    </h6>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Loueur (optionnel)</label>
                        <select name="admin_id" class="form-control @error('admin_id') is-invalid @enderror">
                            <option value="">Aucun loueur assigné</option>
                            @foreach($admins as $admin)
                                <option value="{{ $admin->id }}" {{ old('admin_id', $objetBrouillon->admin_id) == $admin->id ? 'selected' : '' }}>
                                    {{ $admin->nom_structure }}
                                </option>
                            @endforeach
                        </select>
                        @error('admin_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 1: Informations générales --}}
            <div class="card border-left-primary mb-4">
                <div class="card-header bg-light py-2">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-info-circle"></i> Informations générales
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Type</label>
                                <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
                                    <option value="objet" {{ old('type', $objetBrouillon->type) == 'objet' ? 'selected' : '' }}>Objet physique</option>
                                    <option value="service" {{ old('type', $objetBrouillon->type) == 'service' ? 'selected' : '' }}>Service</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Nom <span id="nom-label-text">de l'objet</span> *</label>
                                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                                       value="{{ old('nom', $objetBrouillon->nom) }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                  rows="4">{{ old('description', $objetBrouillon->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 2: Classification --}}
            <div class="card border-left-info mb-4">
                <div class="card-header bg-light py-2">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-tags"></i> Classification
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Catégorie *</label>
                                <select name="categorie_id" id="categorie_id" class="form-control @error('categorie_id') is-invalid @enderror" required>
                                    <option value="">Sélectionner une catégorie</option>
                                    @foreach($categories as $categorie)
                                        <option value="{{ $categorie->id }}" {{ old('categorie_id', $objetBrouillon->categorie_id) == $categorie->id ? 'selected' : '' }}>
                                            {{ $categorie->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('categorie_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sous-catégorie</label>
                                <select name="sous_categorie_id" id="sous_categorie_id" class="form-control @error('sous_categorie_id') is-invalid @enderror">
                                    <option value="">Sélectionner une sous-catégorie (optionnel)</option>
                                </select>
                                @error('sous_categorie_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Type de location *</label>
                                <select name="type_location_id" class="form-control @error('type_location_id') is-invalid @enderror" required>
                                    <option value="">Sélectionner un type</option>
                                    @foreach($typesLocation as $typeLocation)
                                        <option value="{{ $typeLocation->id }}" {{ old('type_location_id', $objetBrouillon->type_location_id) == $typeLocation->id ? 'selected' : '' }}>
                                            {{ $typeLocation->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type_location_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer les modifications
                </button>
                <a href="{{ route('super-admin.objet-brouillons.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
const oldCommuneId = @json(old('commune_id', $objetBrouillon->commune_id));
const oldVilleId = @json(old('ville_id', $objetBrouillon->ville_id));
const oldSousCategorieId = @json(old('sous_categorie_id', $objetBrouillon->sous_categorie_id));
const currentCategorieId = @json($objetBrouillon->categorie_id);
const currentPaysId = @json($objetBrouillon->ville?->pays_id);

// Gestion du changement de type
function toggleObjetFields() {
    const typeSelect = document.getElementById('type');
    if (!typeSelect) return;

    const type = typeSelect.value;
    const cautionField = document.getElementById('caution-field');
    const etatField = document.getElementById('etat-field');
    const mediaSection = document.getElementById('media-section');
    const nomLabel = document.getElementById('nom-label-text');

    if (type === 'service') {
        if (cautionField) cautionField.style.display = 'none';
        if (etatField) etatField.style.display = 'none';
        if (mediaSection) mediaSection.style.display = 'none';
        if (nomLabel) nomLabel.textContent = 'du service';
    } else {
        if (cautionField) cautionField.style.display = 'block';
        if (etatField) etatField.style.display = 'block';
        if (mediaSection) mediaSection.style.display = 'block';
        if (nomLabel) nomLabel.textContent = 'de l\'objet';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleObjetFields();

    const typeSelect = document.getElementById('type');
    if (typeSelect) {
        typeSelect.addEventListener('change', toggleObjetFields);
    }

    // Charger les sous-catégories
    if (currentCategorieId) {
        loadSousCategories(currentCategorieId, oldSousCategorieId);
    }

    // Charger les villes
    if (currentPaysId) {
        loadVilles(currentPaysId, oldVilleId, oldCommuneId);
    }

    // Charger les communes
    if (oldVilleId) {
        loadCommunes(oldVilleId, oldCommuneId);
    }
});

document.getElementById('categorie_id').addEventListener('change', function() {
    const categorieId = this.value;
    const sousCategorieSelect = document.getElementById('sous_categorie_id');
    sousCategorieSelect.innerHTML = '<option value="">Sélectionner une sous-catégorie *</option>';

    if (categorieId) {
        loadSousCategories(categorieId, null);
    } else {
        sousCategorieSelect.innerHTML = '<option value="">Sélectionner d\'abord une catégorie</option>';
        sousCategorieSelect.disabled = true;
        sousCategorieSelect.removeAttribute('required');
    }
});

document.getElementById('pays_id').addEventListener('change', function() {
    const paysId = this.value;
    const villeSelect = document.getElementById('ville_id');
    const communeSelect = document.getElementById('commune_id');
    villeSelect.innerHTML = '<option value="">Sélectionner une ville</option>';
    communeSelect.innerHTML = '<option value="">Sélectionner d\'abord une ville</option>';
    if (paysId) {
        loadVilles(paysId);
    }
});

document.getElementById('ville_id').addEventListener('change', function() {
    const villeId = this.value;
    const communeSelect = document.getElementById('commune_id');
    communeSelect.innerHTML = '<option value="">Sélectionner une commune</option>';
    if (villeId) {
        loadCommunes(villeId);
    }
});

function loadSousCategories(categorieId, selectedSousCategorieId = null) {
    const sousCategorieSelect = document.getElementById('sous_categorie_id');
    sousCategorieSelect.innerHTML = '<option value="">Chargement...</option>';
    sousCategorieSelect.disabled = true;

    // Utiliser la route publique pour charger les sous-catégories
    fetch(`{{ route('public.objets.sous-categories', ':categorieId') }}`.replace(':categorieId', categorieId))
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur HTTP: ' + response.status);
            }
            return response.json();
        })
        .then(sousCategories => {
            if (sousCategories.length === 0) {
                sousCategorieSelect.innerHTML = '<option value="">Aucune sous-catégorie disponible</option>';
                sousCategorieSelect.disabled = true;
            } else {
                sousCategorieSelect.innerHTML = '<option value="">Sélectionner une sous-catégorie (optionnel)</option>';
                const toSelect = selectedSousCategorieId || oldSousCategorieId;
                sousCategories.forEach(sousCategorie => {
                    const option = document.createElement('option');
                    option.value = sousCategorie.id;
                    option.textContent = sousCategorie.nom;
                    if (toSelect && sousCategorie.id == toSelect) {
                        option.selected = true;
                    }
                    sousCategorieSelect.appendChild(option);
                });
                sousCategorieSelect.disabled = false;
            }
        })
        .catch(error => {
            console.error('Erreur lors du chargement des sous-catégories:', error);
            sousCategorieSelect.innerHTML = '<option value="">Erreur de chargement</option>';
            sousCategorieSelect.disabled = false;
        });
}

function loadVilles(paysId, selectedVilleId = null, selectedCommuneId = null) {
    const villeSelect = document.getElementById('ville_id');
    villeSelect.innerHTML = '<option value="">Chargement...</option>';
    villeSelect.disabled = true;

    // Utiliser la route publique
    fetch(`{{ route('public.objets.villes', ':paysId') }}`.replace(':paysId', paysId))
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur HTTP: ' + response.status);
            }
            return response.json();
        })
        .then(villes => {
            villeSelect.innerHTML = '<option value="">Sélectionner une ville</option>';
            const toSelect = selectedVilleId || oldVilleId;
            villes.forEach(ville => {
                const option = document.createElement('option');
                option.value = ville.id;
                option.textContent = ville.nom;
                if (toSelect && ville.id == toSelect) {
                    option.selected = true;
                    loadCommunes(ville.id, selectedCommuneId);
                }
                villeSelect.appendChild(option);
            });
            villeSelect.disabled = false;
        })
        .catch(error => {
            console.error('Erreur lors du chargement des villes:', error);
            villeSelect.innerHTML = '<option value="">Erreur de chargement</option>';
            villeSelect.disabled = false;
        });
}

function loadCommunes(villeId, selectedCommuneId = null) {
    const communeSelect = document.getElementById('commune_id');
    communeSelect.innerHTML = '<option value="">Chargement...</option>';
    communeSelect.disabled = true;

    // Utiliser la route publique
    fetch(`{{ route('public.objets.communes', ':villeId') }}`.replace(':villeId', villeId))
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur HTTP: ' + response.status);
            }
            return response.json();
        })
        .then(communes => {
            communeSelect.innerHTML = '<option value="">Sélectionner une commune</option>';
            const toSelect = selectedCommuneId || oldCommuneId;
            communes.forEach(commune => {
                const option = document.createElement('option');
                option.value = commune.id;
                option.textContent = commune.nom;
                if (toSelect && commune.id == toSelect) {
                    option.selected = true;
                }
                communeSelect.appendChild(option);
            });
            communeSelect.disabled = false;
        })
        .catch(error => {
            console.error('Erreur lors du chargement des communes:', error);
            communeSelect.innerHTML = '<option value="">Erreur de chargement</option>';
            communeSelect.disabled = false;
        });
}
</script>

@include('super-admin.layouts.footer')
