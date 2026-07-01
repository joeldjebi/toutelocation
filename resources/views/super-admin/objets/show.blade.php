@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-box"></i> Détails de l'objet</h1>
    <a href="{{ route('super-admin.objets.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <img src="/{{ $objet->image }}" alt="{{ $objet->nom }}" class="img-fluid mb-3" style="max-height: 300px;">
            </div>
        </div>

        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
            </div>
            <div class="card-body">
                <p><strong>Total réservations :</strong> {{ $stats['total_reservations'] }}</p>
                <p><strong>Réservations actives :</strong> {{ $stats['reservations_actives'] }}</p>
                <p><strong>Revenus totaux :</strong> {{ number_format($stats['revenus_totaux'], 0) }} XOF</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <h4>{{ $objet->nom }}</h4>
                <p><strong>Description :</strong> {{ $objet->description }}</p>
                <p><strong>Catégorie :</strong> {{ $objet->categorie->nom }}</p>
                <p><strong>Loueur :</strong> {{ $objet->admin->nom_structure }}</p>
                <p><strong>Prix :</strong> {{ number_format($objet->prix_location, 0) }} XOF/jour</p>
                <p><strong>Disponibilité :</strong> 
                    @if($objet->disponible)
                        <span class="badge badge-success">Disponible</span>
                    @else
                        <span class="badge badge-secondary">Indisponible</span>
                    @endif
                </p>
                <p><strong>État :</strong> <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $objet->etat)) }}</span></p>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Réservations</h6>
            </div>
            <div class="card-body">
                @forelse($objet->reservations->take(10) as $reservation)
                <div class="border-bottom pb-3 mb-3">
                    <strong>{{ $reservation->user->nom ?? $reservation->nom }} {{ $reservation->user->prenoms ?? $reservation->prenoms }}</strong>
                    <p class="mb-1"><small>{{ $reservation->date_debut->format('d/m/Y') }} - {{ $reservation->date_fin->format('d/m/Y') }}</small></p>
                    <span class="badge badge-{{ $reservation->statut }}">{{ ucfirst($reservation->statut) }}</span>
                </div>
                @empty
                <p class="text-muted">Aucune réservation</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
