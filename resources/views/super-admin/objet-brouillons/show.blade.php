@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-file-alt"></i> Détails du brouillon</h1>
    <div>
        <a href="{{ route('super-admin.objet-brouillons.edit', $objetBrouillon) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Modifier
        </a>
        <a href="{{ route('super-admin.objet-brouillons.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-body text-center">
                @if($objetBrouillon->image)
                    <img src="/{{ $objetBrouillon->image }}" alt="{{ $objetBrouillon->nom }}" class="img-fluid mb-3" style="max-height: 300px; object-fit: contain;">
                @else
                    <div class="bg-light p-5 mb-3" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-image fa-3x text-muted"></i>
                    </div>
                @endif
            </div>
        </div>

        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations générales</h6>
            </div>
            <div class="card-body">
                <p><strong>Type :</strong> 
                    <span class="badge {{ $objetBrouillon->type == 'service' ? 'badge-info' : 'badge-secondary' }}">
                        {{ $objetBrouillon->type == 'service' ? 'Service' : 'Objet' }}
                    </span>
                </p>
                <p><strong>Disponibilité :</strong> 
                    @if($objetBrouillon->disponible)
                        <span class="badge badge-success">Disponible</span>
                    @else
                        <span class="badge badge-secondary">Indisponible</span>
                    @endif
                </p>
                @if($objetBrouillon->etat)
                    <p><strong>État :</strong> 
                        <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $objetBrouillon->etat)) }}</span>
                    </p>
                @endif
                <p><strong>Créé le :</strong> {{ $objetBrouillon->created_at->format('d/m/Y à H:i') }}</p>
                <p><strong>Modifié le :</strong> {{ $objetBrouillon->updated_at->format('d/m/Y à H:i') }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations détaillées</h6>
            </div>
            <div class="card-body">
                <h4>{{ $objetBrouillon->nom }}</h4>
                
                @if($objetBrouillon->description)
                    <p class="mt-3"><strong>Description :</strong></p>
                    <p>{{ $objetBrouillon->description }}</p>
                @endif

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Catégorie :</strong> {{ $objetBrouillon->categorie->nom ?? 'N/A' }}</p>
                        @if($objetBrouillon->sousCategorie)
                            <p><strong>Sous-catégorie :</strong> {{ $objetBrouillon->sousCategorie->nom }}</p>
                        @endif
                        <p><strong>Type de location :</strong> {{ $objetBrouillon->typeLocation->nom ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Prix de location :</strong> {{ number_format($objetBrouillon->prix_location, 0) }} XOF</p>
                        @if($objetBrouillon->prix_caution)
                            <p><strong>Caution :</strong> {{ number_format($objetBrouillon->prix_caution, 0) }} XOF</p>
                        @endif
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Loueur :</strong> {{ $objetBrouillon->admin->nom_structure ?? 'Non assigné' }}</p>
                        @if($objetBrouillon->localisation)
                            <p><strong>Localisation :</strong> {{ $objetBrouillon->localisation }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        @if($objetBrouillon->ville)
                            <p><strong>Ville :</strong> {{ $objetBrouillon->ville->nom }}</p>
                        @endif
                        @if($objetBrouillon->commune)
                            <p><strong>Commune :</strong> {{ $objetBrouillon->commune->nom }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-danger">Actions</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('super-admin.objet-brouillons.destroy', $objetBrouillon) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce brouillon ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Supprimer ce brouillon
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
