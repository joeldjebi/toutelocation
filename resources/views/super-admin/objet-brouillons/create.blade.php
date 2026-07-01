@include('super-admin.layouts.header')

<h1 class="h3 mb-4 text-gray-800">Créer un brouillon d'objet ou service</h1>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Nouveau brouillon</h6>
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

        <form action="{{ route('super-admin.objet-brouillons.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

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
                                <option value="{{ $admin->id }}" {{ old('admin_id') == $admin->id ? 'selected' : '' }}>
                                    {{ $admin->nom_structure }}
                                </option>
                            @endforeach
                        </select>
                        @error('admin_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Sélectionnez le loueur auquel ce brouillon sera associé (optionnel).</small>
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
                        {{-- <div class="col-md-4">
                            <div class="form-group">
                                <label>Type</label>
                                <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
                                    <option value="objet" {{ old('type', 'objet') == 'objet' ? 'selected' : '' }}>Objet physique</option>
                                    <option value="service" {{ old('type') == 'service' ? 'selected' : '' }}>Service</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Choisissez si vous proposez un objet physique ou un service.</small>
                            </div>
                        </div> --}}

                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Nom <span id="nom-label-text">de l'objet</span> *</label>
                                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                                       value="{{ old('nom') }}" required
                                       placeholder="Ex: Table en bois / Jardinage">
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                  rows="4" placeholder="Décrivez votre objet ou service...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div> --}}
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
                                        <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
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
                                    <option value="">@if(old('categorie_id')) Sélectionner une sous-catégorie (optionnel) @else Sélectionner d'abord une catégorie @endif</option>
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
                                        <option value="{{ $typeLocation->id }}" {{ old('type_location_id') == $typeLocation->id ? 'selected' : '' }}>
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

            {{-- Section 3: Tarification et caractéristiques --}}
            {{-- <div class="card border-left-success mb-4">
                <div class="card-header bg-light py-2">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-money-bill-wave"></i> Tarification et caractéristiques
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Prix de location (XOF)</label>
                                <input type="number" step="1" name="prix_location"
                                       class="form-control @error('prix_location') is-invalid @enderror"
                                       value="{{ old('prix_location') }}"
                                       placeholder="0">
                                @error('prix_location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4" id="caution-field">
                            <div class="form-group">
                                <label>Caution (XOF)</label>
                                <input type="number" step="1" name="prix_caution"
                                       class="form-control @error('prix_caution') is-invalid @enderror"
                                       value="{{ old('prix_caution') }}"
                                       placeholder="0">
                                @error('prix_caution')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Montant de la caution pour l'objet</small>
                            </div>
                        </div>

                        <div class="col-md-4" id="etat-field">
                            <div class="form-group">
                                <label>État</label>
                                <select name="etat" class="form-control @error('etat') is-invalid @enderror">
                                    <option value="neuf" {{ old('etat') == 'neuf' ? 'selected' : '' }}>Neuf</option>
                                    <option value="bon_etat" {{ old('etat') == 'bon_etat' || !old('etat') ? 'selected' : '' }}>Bon état</option>
                                    <option value="usage" {{ old('etat') == 'usage' ? 'selected' : '' }}>Usage</option>
                                    <option value="endommage" {{ old('etat') == 'endommage' ? 'selected' : '' }}>Endommagé</option>
                                </select>
                                @error('etat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}

            {{-- Section 4: Localisation --}}
            {{-- <div class="card border-left-warning mb-4">
                <div class="card-header bg-light py-2">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-map-marker-alt"></i> Localisation
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Adresse / Localisation</label>
                                <input type="text" name="localisation"
                                       class="form-control @error('localisation') is-invalid @enderror"
                                       value="{{ old('localisation') }}"
                                       placeholder="Ex: Rue principale, Quartier Cocody">
                                @error('localisation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Pays</label>
                                <select name="pays_id" id="pays_id" class="form-control @error('pays_id') is-invalid @enderror">
                                    <option value="">Sélectionner un pays</option>
                                    @foreach($pays as $paysItem)
                                        <option value="{{ $paysItem->id }}" {{ old('pays_id') == $paysItem->id ? 'selected' : '' }}>
                                            {{ $paysItem->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('pays_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Ville</label>
                                <select name="ville_id" id="ville_id" class="form-control @error('ville_id') is-invalid @enderror">
                                    <option value="">@if(old('pays_id')) Sélectionner une ville @else Sélectionner d'abord un pays @endif</option>
                                </select>
                                @error('ville_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Commune</label>
                                <select name="commune_id" id="commune_id" class="form-control @error('commune_id') is-invalid @enderror">
                                    <option value="">@if(old('ville_id')) Sélectionner une commune @else Sélectionner d'abord une ville @endif</option>
                                </select>
                                @error('commune_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}

            {{-- Section 5: Médias (pour objets physiques uniquement) --}}
            {{-- <div class="card border-left-danger mb-4" id="media-section">
                <div class="card-header bg-light py-2">
                    <h6 class="m-0 font-weight-bold text-danger">
                        <i class="fas fa-image"></i> Image de l'objet
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="image"
                                       class="form-control @error('image') is-invalid @enderror"
                                       accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Taille maximale : 2MB. Formats acceptés : JPG, PNG, WEBP</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}

            {{-- Section 6: Disponibilité --}}
            {{-- <div class="card border-left-secondary mb-4">
                <div class="card-header bg-light py-2">
                    <h6 class="m-0 font-weight-bold text-secondary">
                        <i class="fas fa-toggle-on"></i> Disponibilité
                    </h6>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="disponible" id="disponible"
                                   class="form-check-input" {{ old('disponible', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="disponible">
                                <strong>Disponible pour location</strong>
                            </label>
                            <small class="form-text text-muted d-block">Décochez cette case si l'objet ou le service n'est pas disponible pour le moment.</small>
                        </div>
                    </div>
                </div>
            </div> --}}

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer le brouillon
                </button>
                <a href="{{ route('super-admin.objet-brouillons.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
const oldCommuneId = @json(old('commune_id'));
const oldVilleId = @json(old('ville_id'));
const oldSousCategorieId = @json(old('sous_categorie_id'));

// Gestion du changement de type (objet/service)
function toggleObjetFields() {
    const typeSelect = document.getElementById('type');
    if (!typeSelect) return;

    const type = typeSelect.value;
    const cautionField = document.getElementById('caution-field');
    const etatField = document.getElementById('etat-field');
    const mediaSection = document.getElementById('media-section');
    const nomLabel = document.getElementById('nom-label-text');

    if (type === 'service') {
        // Masquer les champs spécifiques aux objets
        if (cautionField) cautionField.style.display = 'none';
        if (etatField) etatField.style.display = 'none';
        if (mediaSection) mediaSection.style.display = 'none';
        if (nomLabel) nomLabel.textContent = 'du service';
    } else {
        // Afficher les champs pour les objets
        if (cautionField) cautionField.style.display = 'block';
        if (etatField) etatField.style.display = 'block';
        if (mediaSection) mediaSection.style.display = 'block';
        if (nomLabel) nomLabel.textContent = 'de l\'objet';
    }
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser l'affichage des champs selon le type
    toggleObjetFields();

    // Ajouter l'événement de changement de type
    const typeSelect = document.getElementById('type');
    if (typeSelect) {
        typeSelect.addEventListener('change', toggleObjetFields);
    }

    // Charger les sous-catégories si une catégorie est déjà sélectionnée
    const categorieId = document.getElementById('categorie_id').value;
    if (categorieId) {
        loadSousCategories(categorieId);
    }

    // Charger les villes si un pays est déjà sélectionné
    const paysId = document.getElementById('pays_id').value;
    if (paysId) {
        loadVilles(paysId);
    }

    // Charger les communes si une ville est déjà sélectionnée
    if (oldVilleId) {
        loadCommunes(oldVilleId);
    }
});

// Gestion du changement de catégorie
document.getElementById('categorie_id').addEventListener('change', function() {
    const categorieId = this.value;
    const sousCategorieSelect = document.getElementById('sous_categorie_id');

    // Réinitialiser le select des sous-catégories
    sousCategorieSelect.innerHTML = '<option value="">Sélectionner une sous-catégorie *</option>';

    if (categorieId) {
        loadSousCategories(categorieId, null);
    } else {
        sousCategorieSelect.innerHTML = '<option value="">Sélectionner d\'abord une catégorie</option>';
        sousCategorieSelect.disabled = true;
        sousCategorieSelect.removeAttribute('required');
    }
});

// Gestion du changement de pays
document.getElementById('pays_id').addEventListener('change', function() {
    const paysId = this.value;
    const villeSelect = document.getElementById('ville_id');
    const communeSelect = document.getElementById('commune_id');

    // Réinitialiser les selects des villes et communes
    villeSelect.innerHTML = '<option value="">Sélectionner une ville</option>';
    communeSelect.innerHTML = '<option value="">Sélectionner d\'abord une ville</option>';

    if (paysId) {
        loadVilles(paysId);
    } else {
        villeSelect.innerHTML = '<option value="">Sélectionner d\'abord un pays</option>';
        communeSelect.innerHTML = '<option value="">Sélectionner d\'abord une ville</option>';
    }
});

// Gestion du changement de ville
document.getElementById('ville_id').addEventListener('change', function() {
    const villeId = this.value;
    const communeSelect = document.getElementById('commune_id');

    // Réinitialiser le select des communes
    communeSelect.innerHTML = '<option value="">Sélectionner une commune</option>';

    if (villeId) {
        loadCommunes(villeId);
    } else {
        communeSelect.innerHTML = '<option value="">Sélectionner d\'abord une ville</option>';
    }
});

// Fonction pour charger les sous-catégories d'une catégorie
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
            sousCategorieSelect.innerHTML = '<option value="">Sélectionner une sous-catégorie (optionnel)</option>';

            if (sousCategories.length === 0) {
                sousCategorieSelect.innerHTML = '<option value="">Aucune sous-catégorie disponible</option>';
                sousCategorieSelect.disabled = true;
            } else {
                sousCategorieSelect.innerHTML = '<option value="">Sélectionner une sous-catégorie (optionnel)</option>';
                sousCategories.forEach(sousCategorie => {
                    const option = document.createElement('option');
                    option.value = sousCategorie.id;
                    option.textContent = sousCategorie.nom;
                    const toSelect = selectedSousCategorieId || oldSousCategorieId;
                    if (toSelect && sousCategorie.id == toSelect) {
                        option.selected = true;
                    }
                    sousCategorieSelect.appendChild(option);
                });
                sousCategorieSelect.disabled = false;
            }

            sousCategorieSelect.disabled = false;
        })
        .catch(error => {
            console.error('Erreur lors du chargement des sous-catégories:', error);
            sousCategorieSelect.innerHTML = '<option value="">Erreur de chargement</option>';
            sousCategorieSelect.disabled = false;
        });
}

// Fonction pour charger les villes d'un pays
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

            villes.forEach(ville => {
                const option = document.createElement('option');
                option.value = ville.id;
                option.textContent = ville.nom;
                const toSelect = selectedVilleId || oldVilleId;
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

// Fonction pour charger les communes d'une ville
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

            communes.forEach(commune => {
                const option = document.createElement('option');
                option.value = commune.id;
                option.textContent = commune.nom;
                const toSelect = selectedCommuneId || oldCommuneId;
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
