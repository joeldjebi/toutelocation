@include('admin.layouts.header')

<h1 class="h3 mb-4 text-gray-800">Détails de l'objet</h1>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Nom :</strong></div>
                    <div class="col-sm-8">{{ $objet->nom }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Type :</strong></div>
                    <div class="col-sm-8">
                        @if($objet->type === 'service')
                            <span class="badge badge-info">Service</span>
                        @else
                            <span class="badge badge-secondary">Objet physique</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Catégorie :</strong></div>
                    <div class="col-sm-8">{{ $objet->categorie ? $objet->categorie->nom : '-' }}</div>
                </div>
                @if($objet->sousCategorie)
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Sous-catégorie :</strong></div>
                    <div class="col-sm-8">{{ $objet->sousCategorie->nom }}</div>
                </div>
                @endif
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Type de location :</strong></div>
                    <div class="col-sm-8">{{ $objet->typeLocation ? $objet->typeLocation->nom : '-' }}</div>
                </div>
                @if($objet->description)
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Description :</strong></div>
                    <div class="col-sm-8">{{ $objet->description }}</div>
                </div>
                @endif
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Prix de location :</strong></div>
                    <div class="col-sm-8">{{ number_format($objet->prix_location, 0) }} XOF</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Caution :</strong></div>
                    <div class="col-sm-8">{{ $objet->prix_caution ? number_format($objet->prix_caution, 0) . ' XOF' : 'Aucune' }}</div>
                </div>
                @if($objet->type === 'objet')
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>État :</strong></div>
                    <div class="col-sm-8">
                        @php
                            $etats = [
                                'neuf' => 'Neuf',
                                'bon_etat' => 'Bon état',
                                'usage' => 'Usage',
                                'endommage' => 'Endommagé'
                            ];
                        @endphp
                        {{ $etats[$objet->etat] ?? $objet->etat }}
                    </div>
                </div>
                @endif
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Disponible :</strong></div>
                    <div class="col-sm-8">
                        @if($objet->disponible)
                            <span class="badge badge-success">Oui</span>
                        @else
                            <span class="badge badge-danger">Non</span>
                        @endif
                    </div>
                </div>
                @if($objet->localisation)
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Localisation :</strong></div>
                    <div class="col-sm-8">{{ $objet->localisation }}</div>
                </div>
                @endif
                @if($objet->ville || $objet->commune)
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Ville / Commune :</strong></div>
                    <div class="col-sm-8">
                        {{ $objet->ville ? $objet->ville->nom : '' }}{{ $objet->ville && $objet->commune ? ' - ' : '' }}{{ $objet->commune ? $objet->commune->nom : '' }}
                        @if(!$objet->ville && !$objet->commune)
                            -
                        @endif
                    </div>
                </div>
                @endif
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Créé par :</strong></div>
                    <div class="col-sm-8">{{ $objet->admin->nom }} {{ $objet->admin->prenoms }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Date de création :</strong></div>
                    <div class="col-sm-8">{{ $objet->created_at->format('d/m/Y H:i') }}</div>
                </div>
                @if($objet->updated_at && $objet->updated_at != $objet->created_at)
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Dernière modification :</strong></div>
                    <div class="col-sm-8">{{ $objet->updated_at->format('d/m/Y H:i') }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Section Conditions et prérequis --}}
        @if($objet->conditions->count() > 0)
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-clipboard-list"></i> Conditions et prérequis de location
                </h6>
                <a href="{{ route('admin.objets.conditions.index', $objet) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i> Gérer
                </a>
            </div>
            <div class="card-body">
                <ol class="mb-0">
                    @foreach($objet->conditions as $condition)
                        <li class="mb-3">
                            <strong>{{ $condition->titre }}</strong>
                            @if($condition->obligatoire)
                                <span class="badge badge-danger ml-2">Obligatoire</span>
                            @else
                                <span class="badge badge-warning ml-2">Optionnel</span>
                            @endif
                            @if($condition->description)
                                <p class="mb-0 mt-1 text-muted">{{ $condition->description }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
        @else
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-clipboard-list"></i> Conditions et prérequis de location
                </h6>
                <a href="{{ route('admin.objets.conditions.create', $objet) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Ajouter
                </a>
            </div>
            <div class="card-body text-center py-4">
                <i class="fas fa-clipboard-list fa-2x text-muted mb-3"></i>
                <p class="text-muted mb-0">Aucune condition définie pour cet objet</p>
                <a href="{{ route('admin.objets.conditions.create', $objet) }}" class="btn btn-primary mt-3">
                    <i class="fas fa-plus"></i> Ajouter des conditions
                </a>
            </div>
        </div>
        @endif
    </div>
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Image</h6>
            </div>
            <div class="card-body text-center">
                @if($objet->image)
                    <img src="/{{ $objet->image }}" 
                         alt="{{ $objet->nom }}" 
                         class="img-fluid" 
                         style="max-height: 400px; border-radius: 4px;">
                @else
                    <p class="text-muted">Aucune image</p>
                @endif
            </div>
        </div>
        <div class="card shadow">
            <div class="card-body">
                @if($peutModifierSupprimer ?? true)
                    <a href="{{ route('admin.objets.edit', $objet) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <form action="{{ route('admin.objets.destroy', $objet) }}" 
                          method="POST" 
                          class="mt-2"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet objet ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                @else
                    <p class="text-muted mb-2"><i class="fas fa-info-circle"></i> Modifier / Supprimer indisponible : une ou plusieurs demandes sont en attente ou en cours.</p>
                @endif
                <a href="{{ route('admin.objets.index') }}" class="btn btn-secondary btn-block mt-2">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>

@include('admin.layouts.footer')

