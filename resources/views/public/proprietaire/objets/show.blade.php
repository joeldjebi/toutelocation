@extends('public.layouts.app')

@section('title', 'Détails de l\'objet')

@include('public.proprietaire.styles')

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
    <h1 class="h4 mb-4">Détails de l'objet</h1>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Informations</h6></div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4"><strong>Nom :</strong></div>
                        <div class="col-sm-8">{{ $objet->nom }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4"><strong>Type :</strong></div>
                        <div class="col-sm-8">
                            @if($objet->type === 'service')<span class="badge badge-info">Service</span>
                            @else<span class="badge badge-secondary">Objet physique</span>@endif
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
                        <div class="col-sm-8">{{ ['neuf' => 'Neuf', 'bon_etat' => 'Bon état', 'usage' => 'Usage', 'endommage' => 'Endommagé'][$objet->etat] ?? $objet->etat }}</div>
                    </div>
                    @endif
                    <div class="row mb-3">
                        <div class="col-sm-4"><strong>Disponible :</strong></div>
                        <div class="col-sm-8">
                            @if($objet->disponible)<span class="badge badge-success">Oui</span>@else<span class="badge badge-danger">Non</span>@endif
                        </div>
                    </div>
                    @if($objet->conditions->count() > 0)
                    <div class="row mb-3">
                        <div class="col-12"><strong>Conditions :</strong></div>
                        <div class="col-12"><ol class="mb-0 pl-3">@foreach($objet->conditions as $c)<li>{{ $c->titre }} @if($c->obligatoire)<span class="badge badge-danger">Obligatoire</span>@endif</li>@endforeach</ol></div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    @if($objet->image)
                        <img src="/{{ $objet->image }}" alt="{{ $objet->nom }}" class="img-fluid rounded" style="max-height: 300px;">
                    @else
                        <p class="text-muted">Aucune image</p>
                    @endif
                </div>
            </div>
            <div class="card shadow">
                <div class="card-body">
                    @if($peutModifierSupprimer ?? true)
                        <a href="{{ route('public.user.proprietaire.objets.edit', $objet) }}" class="btn btn-warning btn-block"><i class="fas fa-edit"></i> Modifier</a>
                        <form action="{{ route('public.user.proprietaire.objets.destroy', $objet) }}" method="POST" class="mt-2" onsubmit="return confirm('Supprimer cet objet ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-block"><i class="fas fa-trash"></i> Supprimer</button>
                        </form>
                    @else
                        <p class="text-muted mb-2"><i class="fas fa-info-circle"></i> Modifier / Supprimer indisponible : une ou plusieurs demandes sont en attente ou en cours.</p>
                    @endif
                    <a href="{{ route('public.user.proprietaire.objets.index') }}" class="btn btn-secondary btn-block mt-2"><i class="fas fa-arrow-left"></i> Retour</a>
                </div>
            </div>
        </div>
    </div>
        </main>
    </div>
</div>
@endsection
