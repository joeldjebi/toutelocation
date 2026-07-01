@include('admin.layouts.header')

<h1 class="h3 mb-4 text-gray-800">Modifier l'objet</h1>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Modification</h6>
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

        <form action="{{ route('admin.objets.update', $objet) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nom de l'objet *</label>
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $objet->nom) }}" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Catégorie *</label>
                        <select name="categorie_id" class="form-control @error('categorie_id') is-invalid @enderror" required>
                            <option value="">Sélectionner une catégorie</option>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}" {{ old('categorie_id', $objet->categorie_id) == $categorie->id ? 'selected' : '' }}>
                                    {{ $categorie->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('categorie_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Type de location *</label>
                        <select name="type_location_id" class="form-control @error('type_location_id') is-invalid @enderror" required>
                            <option value="">Sélectionner un type</option>
                            @foreach($typesLocation as $typeLocation)
                                <option value="{{ $typeLocation->id }}" {{ old('type_location_id', $objet->type_location_id) == $typeLocation->id ? 'selected' : '' }}>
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

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                          rows="4">{{ old('description', $objet->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Prix de location (XOF) *</label>
                        <input type="number" step="1" name="prix_location"
                               class="form-control @error('prix_location') is-invalid @enderror"
                               value="{{ old('prix_location', $objet->prix_location) }}" required>
                        @error('prix_location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Caution (XOF)</label>
                        <input type="number" step="1" name="prix_caution"
                               class="form-control @error('prix_caution') is-invalid @enderror"
                               value="{{ old('prix_caution', $objet->prix_caution) }}">
                        @error('prix_caution')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>État *</label>
                        <select name="etat" class="form-control @error('etat') is-invalid @enderror" required>
                            <option value="neuf" {{ old('etat', $objet->etat) == 'neuf' ? 'selected' : '' }}>Neuf</option>
                            <option value="bon_etat" {{ old('etat', $objet->etat) == 'bon_etat' ? 'selected' : '' }}>Bon état</option>
                            <option value="usage" {{ old('etat', $objet->etat) == 'usage' ? 'selected' : '' }}>Usage</option>
                            <option value="endommage" {{ old('etat', $objet->etat) == 'endommage' ? 'selected' : '' }}>Endommagé</option>
                        </select>
                        @error('etat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Localisation</label>
                        <input type="text" name="localisation"
                               class="form-control @error('localisation') is-invalid @enderror"
                               value="{{ old('localisation', $objet->localisation) }}">
                        @error('localisation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Ville</label>
                        <select name="ville_id" id="ville_id" class="form-control @error('ville_id') is-invalid @enderror">
                            <option value="">Sélectionner une ville</option>
                            @foreach($villes as $ville)
                                <option value="{{ $ville->id }}" {{ old('ville_id', $objet->ville_id) == $ville->id ? 'selected' : '' }}>
                                    {{ $ville->nom }}
                                </option>
                            @endforeach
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
                            <option value="">@if(old('ville_id', $objet->ville_id)) Sélectionner une commune @else Sélectionner d'abord une ville @endif</option>
                        </select>
                        @error('commune_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Image</label>
                        @if($objet->image)
                            <div class="mb-2">
                                <img src="/{{ $objet->image }}"
                                     alt="{{ $objet->nom }}"
                                     style="max-width: 200px; max-height: 200px; border-radius: 4px;">
                            </div>
                        @endif
                        <input type="file" name="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Taille maximale : 2MB. Laisser vide pour conserver l'image actuelle.</small>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <div class="form-check">
                    <input type="checkbox" name="disponible" id="disponible"
                           class="form-check-input" {{ old('disponible', $objet->disponible) ? 'checked' : '' }}>
                    <label class="form-check-label" for="disponible">
                        Disponible pour location
                    </label>
                </div>
            </div>

            {{-- Section Conditions et prérequis --}}
            <div class="card border-left-primary mb-4">
                <div class="card-header bg-light py-2">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-clipboard-list"></i> Conditions et prérequis de location
                    </h6>
                </div>
                <div class="card-body">
                    <div id="conditions-container">
                        @php
                            $existingConditions = old('conditions', $objet->conditions->toArray());
                            if (empty($existingConditions)) {
                                $existingConditions = [['titre' => '', 'description' => '', 'ordre' => 1, 'obligatoire' => true]];
                            }
                        @endphp
                        @foreach($existingConditions as $index => $condition)
                            <div class="condition-item border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 text-primary">Condition #{{ $index + 1 }}</h6>
                                    <button type="button" class="btn btn-sm btn-danger remove-condition" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small">Titre *</label>
                                            <input type="text"
                                                   name="conditions[{{ $index }}][titre]"
                                                   class="form-control form-control-sm"
                                                   value="{{ $condition['titre'] ?? '' }}"
                                                   placeholder="Ex: Pièce d'identité requise">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mb-2">
                                            <label class="small">Ordre</label>
                                            <input type="number"
                                                   name="conditions[{{ $index }}][ordre]"
                                                   class="form-control form-control-sm"
                                                   value="{{ $condition['ordre'] ?? ($index + 1) }}"
                                                   min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mb-2">
                                            <label class="small">&nbsp;</label>
                                            <div class="form-check mt-2">
                                                <input type="checkbox"
                                                       name="conditions[{{ $index }}][obligatoire]"
                                                       id="obligatoire_{{ $index }}"
                                                       class="form-check-input"
                                                       {{ ($condition['obligatoire'] ?? true) ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="obligatoire_{{ $index }}">
                                                    Obligatoire
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <label class="small">Description</label>
                                    <textarea name="conditions[{{ $index }}][description]"
                                              class="form-control form-control-sm"
                                              rows="2"
                                              placeholder="Détails de la condition (optionnel)">{{ $condition['description'] ?? '' }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-sm btn-success" id="add-condition-btn">
                        <i class="fas fa-plus"></i> Ajouter une condition
                    </button>
                    <small class="form-text text-muted d-block mt-2">
                        Vous pouvez ajouter plusieurs conditions. Laissez le titre vide pour ignorer une condition.
                    </small>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
                <a href="{{ route('admin.objets.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
let conditionIndex = {{ count($existingConditions) }};

document.getElementById('add-condition-btn').addEventListener('click', function() {
    const container = document.getElementById('conditions-container');
    const conditionDiv = document.createElement('div');
    conditionDiv.className = 'condition-item border rounded p-3 mb-3';
    conditionDiv.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0 text-primary">Condition #${conditionIndex + 1}</h6>
            <button type="button" class="btn btn-sm btn-danger remove-condition" title="Supprimer">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-2">
                    <label class="small">Titre *</label>
                    <input type="text"
                           name="conditions[${conditionIndex}][titre]"
                           class="form-control form-control-sm"
                           placeholder="Ex: Pièce d'identité requise">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-2">
                    <label class="small">Ordre</label>
                    <input type="number"
                           name="conditions[${conditionIndex}][ordre]"
                           class="form-control form-control-sm"
                           value="${conditionIndex + 1}"
                           min="0">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-2">
                    <label class="small">&nbsp;</label>
                    <div class="form-check mt-2">
                        <input type="checkbox"
                               name="conditions[${conditionIndex}][obligatoire]"
                               id="obligatoire_${conditionIndex}"
                               class="form-check-input"
                               checked>
                        <label class="form-check-label small" for="obligatoire_${conditionIndex}">
                            Obligatoire
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group mb-0">
            <label class="small">Description</label>
            <textarea name="conditions[${conditionIndex}][description]"
                      class="form-control form-control-sm"
                      rows="2"
                      placeholder="Détails de la condition (optionnel)"></textarea>
        </div>
    `;
    container.appendChild(conditionDiv);
    conditionIndex++;

    // Ajouter l'événement de suppression
    conditionDiv.querySelector('.remove-condition').addEventListener('click', function() {
        conditionDiv.remove();
        updateConditionNumbers();
    });
});

function updateConditionNumbers() {
    const items = document.querySelectorAll('.condition-item');
    items.forEach((item, index) => {
        item.querySelector('h6').textContent = `Condition #${index + 1}`;
    });
}

// Ajouter les événements de suppression aux conditions existantes
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.remove-condition').forEach(function(btn) {
        btn.addEventListener('click', function() {
            this.closest('.condition-item').remove();
            updateConditionNumbers();
        });
    });

    // Charger les communes si une ville est déjà sélectionnée
    const villeId = document.getElementById('ville_id').value;
    if (villeId) {
        loadCommunes(villeId);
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

// Fonction pour charger les communes d'une ville
function loadCommunes(villeId) {
    const communeSelect = document.getElementById('commune_id');
    const oldCommuneId = @json(old('commune_id', $objet->commune_id));
    communeSelect.innerHTML = '<option value="">Chargement...</option>';
    communeSelect.disabled = true;

    fetch(`{{ route('admin.objets.communes', ':villeId') }}`.replace(':villeId', villeId))
        .then(response => response.json())
        .then(communes => {
            communeSelect.innerHTML = '<option value="">Sélectionner une commune</option>';

            communes.forEach(commune => {
                const option = document.createElement('option');
                option.value = commune.id;
                option.textContent = commune.nom;
                // Sélectionner si c'était l'ancienne valeur
                if (oldCommuneId && commune.id == oldCommuneId) {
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

@include('admin.layouts.footer')

