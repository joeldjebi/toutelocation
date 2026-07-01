@extends('public.layouts.app')

@section('title', 'Ajouter un objet ou un service')

@include('public.proprietaire.styles')

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
    <h1 class="h4 mb-4">Ajouter un objet ou un service</h1>

    <div class="card shadow">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Nouvel objet ou un service</h6></div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif

            @php
                $fromBrouillon = $brouillon ?? null;
                $val = function($key, $default = '') use ($fromBrouillon) {
                    $v = old($key);
                    if ($v !== null && $v !== '') return $v;
                    return $fromBrouillon ? data_get($fromBrouillon, $key) : $default;
                };
            @endphp

            @if($brouillons->isNotEmpty())
                <div class="alert alert-light border mb-4">
                    <label class="font-weight-bold small text-secondary mb-1"><i class="fas fa-file-alt"></i> Partir d'un brouillon</label>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <select id="select-brouillon" class="form-control form-control-sm" style="max-width: 280px;">
                            <option value="">— Nouveau (ne pas charger de brouillon) —</option>
                            @foreach($brouillons as $b)
                                <option value="{{ $b->id }}" {{ $fromBrouillon && $fromBrouillon->id == $b->id ? 'selected' : '' }}>{{ $b->nom ?: 'Sans nom' }} ({{ $b->created_at->format('d/m/Y') }})</option>
                            @endforeach
                        </select>
                        <a href="{{ route('public.user.proprietaire.objets.create') }}" id="btn-charger-brouillon" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> Charger</a>
                    </div>
                    <small class="text-muted">Sélectionnez un brouillon puis cliquez sur Charger pour pré-remplir le formulaire.</small>
                </div>
            @endif

            <form action="{{ route('public.user.proprietaire.objets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Type *</label>
                            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="objet" {{ $val('type', 'objet') == 'objet' ? 'selected' : '' }}>Objet physique</option>
                                <option value="service" {{ $val('type') == 'service' ? 'selected' : '' }}>Service</option>
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Nom *</label>
                            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ $val('nom') }}" required placeholder="Ex: Table en bois">
                            @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Décrivez votre objet ou service...">{{ $val('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Catégorie *</label>
                            <select name="categorie_id" id="categorie_id" class="form-control @error('categorie_id') is-invalid @enderror" required>
                                <option value="">Sélectionner une catégorie</option>
                                @foreach($categories as $categorie)
                                    <option value="{{ $categorie->id }}" {{ (string)$val('categorie_id') === (string)$categorie->id ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                                @endforeach
                            </select>
                            @error('categorie_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Sous-catégorie</label>
                            <select name="sous_categorie_id" id="sous_categorie_id" class="form-control @error('sous_categorie_id') is-invalid @enderror">
                                <option value="">Sélectionner d'abord une catégorie</option>
                            </select>
                            @error('sous_categorie_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Prix de location (XOF) *</label>
                            <input type="number" step="1" name="prix_location" class="form-control @error('prix_location') is-invalid @enderror" value="{{ $val('prix_location') }}" required>
                            @error('prix_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Caution (XOF)</label>
                            <input type="number" step="1" name="prix_caution" class="form-control @error('prix_caution') is-invalid @enderror" value="{{ $val('prix_caution') }}">
                            @error('prix_caution')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>État *</label>
                            <select name="etat" id="etat" class="form-control @error('etat') is-invalid @enderror">
                                <option value="neuf" {{ $val('etat') == 'neuf' ? 'selected' : '' }}>Neuf</option>
                                <option value="bon_etat" {{ $val('etat', 'bon_etat') == 'bon_etat' ? 'selected' : '' }}>Bon état</option>
                                <option value="usage" {{ $val('etat') == 'usage' ? 'selected' : '' }}>Usage</option>
                                <option value="endommage" {{ $val('etat') == 'endommage' ? 'selected' : '' }}>Endommagé</option>
                            </select>
                            @error('etat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Localisation</label>
                            <input type="text" name="localisation" class="form-control @error('localisation') is-invalid @enderror" value="{{ $val('localisation') }}" placeholder="Adresse ou quartier">
                            @error('localisation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Ville</label>
                            <select name="ville_id" id="ville_id" class="form-control @error('ville_id') is-invalid @enderror">
                                <option value="">Sélectionner une ville</option>
                                @foreach($villes as $ville)
                                    <option value="{{ $ville->id }}" {{ (string)$val('ville_id') === (string)$ville->id ? 'selected' : '' }}>{{ $ville->nom }}</option>
                                @endforeach
                            </select>
                            @error('ville_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Commune</label>
                            <select name="commune_id" id="commune_id" class="form-control @error('commune_id') is-invalid @enderror">
                                <option value="">Sélectionner d'abord une ville</option>
                            </select>
                            @error('commune_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="form-text text-muted">Max 2MB. Pour un service, l'image de la catégorie peut être utilisée si vide.</small>
                </div>

                <div class="form-group">
                    <div class="form-check">
                        @php $disponibleChecked = $fromBrouillon ? old('disponible', $fromBrouillon->disponible) : old('disponible', true); @endphp
                        <input type="checkbox" name="disponible" id="disponible" class="form-check-input" {{ $disponibleChecked ? 'checked' : '' }}>
                        <label class="form-check-label" for="disponible">Disponible pour location</label>
                    </div>
                </div>

                <div class="card border-left-primary mb-4">
                    <div class="card-header bg-light py-2"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-clipboard-list"></i> Conditions (optionnel)</h6></div>
                    <div class="card-body">
                        <div id="conditions-container">
                            <div class="condition-item border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 text-primary">Condition #1</h6>
                                    <button type="button" class="btn btn-sm btn-danger remove-condition"><i class="fas fa-trash"></i></button>
                                </div>
                                <div class="row">
                                    <div class="col-md-6"><div class="form-group mb-2"><label class="small">Titre</label><input type="text" name="conditions[0][titre]" class="form-control form-control-sm" placeholder="Ex: Pièce d'identité"></div></div>
                                    <div class="col-md-3"><div class="form-group mb-2"><label class="small">Ordre</label><input type="number" name="conditions[0][ordre]" class="form-control form-control-sm" value="1" min="0"></div></div>
                                    <div class="col-md-3"><div class="form-group mb-2"><label class="small">&nbsp;</label><div class="form-check mt-2"><input type="checkbox" name="conditions[0][obligatoire]" class="form-check-input" checked><label class="form-check-label small">Obligatoire</label></div></div></div>
                                </div>
                                <div class="form-group mb-0"><label class="small">Description</label><textarea name="conditions[0][description]" class="form-control form-control-sm" rows="2"></textarea></div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-success" id="add-condition-btn"><i class="fas fa-plus"></i> Ajouter une condition</button>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
                    <a href="{{ route('public.user.proprietaire.objets.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
        </main>
    </div>
</div>

<script>
let conditionIndex = 1;
document.getElementById('add-condition-btn').addEventListener('click', function() {
    const container = document.getElementById('conditions-container');
    const conditionDiv = document.createElement('div');
    conditionDiv.className = 'condition-item border rounded p-3 mb-3';
    conditionDiv.innerHTML = '<div class="d-flex justify-content-between align-items-center mb-2"><h6 class="mb-0 text-primary">Condition #' + (conditionIndex + 1) + '</h6><button type="button" class="btn btn-sm btn-danger remove-condition"><i class="fas fa-trash"></i></button></div><div class="row"><div class="col-md-6"><div class="form-group mb-2"><label class="small">Titre</label><input type="text" name="conditions[' + conditionIndex + '][titre]" class="form-control form-control-sm"></div></div><div class="col-md-3"><div class="form-group mb-2"><label class="small">Ordre</label><input type="number" name="conditions[' + conditionIndex + '][ordre]" class="form-control form-control-sm" value="' + (conditionIndex + 1) + '" min="0"></div></div><div class="col-md-3"><div class="form-group mb-2"><label class="small">&nbsp;</label><div class="form-check mt-2"><input type="checkbox" name="conditions[' + conditionIndex + '][obligatoire]" class="form-check-input" checked><label class="form-check-label small">Obligatoire</label></div></div></div></div><div class="form-group mb-0"><label class="small">Description</label><textarea name="conditions[' + conditionIndex + '][description]" class="form-control form-control-sm" rows="2"></textarea></div>';
    container.appendChild(conditionDiv);
    conditionIndex++;
    conditionDiv.querySelector('.remove-condition').addEventListener('click', function() { conditionDiv.remove(); updateConditionNumbers(); });
});
function updateConditionNumbers() {
    document.querySelectorAll('.condition-item').forEach((item, index) => { item.querySelector('h6').textContent = 'Condition #' + (index + 1); });
}
document.querySelectorAll('.remove-condition').forEach(function(btn) {
    btn.addEventListener('click', function() { this.closest('.condition-item').remove(); updateConditionNumbers(); });
});
var initialCommuneId = "{{ old('commune_id', $fromBrouillon ? $fromBrouillon->commune_id : '') }}";
var initialSousCategorieId = "{{ old('sous_categorie_id', $fromBrouillon ? $fromBrouillon->sous_categorie_id : '') }}";
var createUrl = "{{ route('public.user.proprietaire.objets.create') }}";
document.getElementById('select-brouillon').addEventListener('change', function() {
    var btn = document.getElementById('btn-charger-brouillon');
    btn.href = this.value ? createUrl + '?brouillon=' + this.value : createUrl;
});
document.getElementById('btn-charger-brouillon').href = document.getElementById('select-brouillon').value ? createUrl + '?brouillon=' + document.getElementById('select-brouillon').value : createUrl;

function syncEtatWithType() {
    const typeSelect = document.getElementById('type');
    const etatSelect = document.getElementById('etat');
    if (!typeSelect || !etatSelect) return;

    const isService = typeSelect.value === 'service';
    etatSelect.disabled = isService;

    if (isService) {
        etatSelect.value = 'bon_etat';
    }
}

document.getElementById('type').addEventListener('change', syncEtatWithType);
syncEtatWithType();

document.getElementById('ville_id').addEventListener('change', function() {
    const communeSelect = document.getElementById('commune_id');
    communeSelect.innerHTML = this.value ? '<option value="">Sélectionner une commune</option>' : '<option value="">Sélectionner d\'abord une ville</option>';
    if (this.value) {
        communeSelect.disabled = true;
        communeSelect.innerHTML = '<option value="">Chargement...</option>';
        fetch(`{{ route('public.user.proprietaire.objets.communes', ['ville' => '__ID__']) }}`.replace('__ID__', this.value))
            .then(r => r.json())
            .then(communes => {
                communeSelect.innerHTML = '<option value="">Sélectionner une commune</option>';
                communes.forEach(c => { const o = document.createElement('option'); o.value = c.id; o.textContent = c.nom; communeSelect.appendChild(o); });
                communeSelect.disabled = false;
                if (initialCommuneId) { communeSelect.value = initialCommuneId; initialCommuneId = ''; }
            })
            .catch(() => { communeSelect.innerHTML = '<option value="">Erreur</option>'; communeSelect.disabled = false; });
    }
});
document.getElementById('categorie_id').addEventListener('change', function() {
    const sousSelect = document.getElementById('sous_categorie_id');
    sousSelect.innerHTML = this.value ? '<option value="">Chargement...</option>' : '<option value="">Sélectionner d\'abord une catégorie</option>';
    if (this.value) {
        fetch(`{{ route('public.user.proprietaire.objets.sous-categories', ['categorie' => '__ID__']) }}`.replace('__ID__', this.value))
            .then(r => r.json())
            .then(sous => {
                sousSelect.innerHTML = '<option value="">Sous-catégorie (optionnel)</option>';
                sous.forEach(s => { const o = document.createElement('option'); o.value = s.id; o.textContent = s.nom; sousSelect.appendChild(o); });
                if (initialSousCategorieId) { sousSelect.value = initialSousCategorieId; initialSousCategorieId = ''; }
            });
    }
});
@if($val('ville_id'))
(function(){ var v=document.getElementById('ville_id'); if(v && v.value) v.dispatchEvent(new Event('change')); })();
@endif
@if($val('categorie_id'))
(function(){ var c=document.getElementById('categorie_id'); if(c && c.value) c.dispatchEvent(new Event('change')); })();
@endif
</script>
@endsection
