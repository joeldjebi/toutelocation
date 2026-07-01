@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user-tie"></i> Détails du loueur</h1>
    <a href="{{ route('super-admin.loueurs.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> {{ $loueur->nom }}</p>
                <p><strong>Prénom :</strong> {{ $loueur->prenoms }}</p>
                <p><strong>Structure :</strong> {{ $loueur->nom_structure }}</p>
                <p><strong>Email :</strong> {{ $loueur->email }}</p>
                <p><strong>Téléphone :</strong> {{ $loueur->telephone ?? 'N/A' }}</p>
                <p><strong>Balance :</strong> <strong class="text-success">{{ number_format($loueur->balance, 0) }} XOF</strong></p>
            </div>
        </div>

        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
            </div>
            <div class="card-body">
                <p><strong>Total objets :</strong> {{ $stats['total_objets'] }}</p>
                <p><strong>Objets actifs :</strong> {{ $stats['objets_actifs'] }}</p>
                <p><strong>Total réservations :</strong> {{ $stats['total_reservations'] }}</p>
                <p><strong>Réservations actives :</strong> {{ $stats['reservations_actives'] }}</p>
                <p><strong>Total litiges :</strong> {{ $stats['total_litiges'] }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Objets récents</h6>
            </div>
            <div class="card-body">
                @forelse($loueur->objets->take(10) as $objet)
                <div class="border-bottom pb-3 mb-3">
                    <strong>{{ $objet->nom }}</strong>
                    <p class="mb-1"><small>{{ $objet->categorie->nom }} - {{ number_format($objet->prix_location, 0) }} XOF/jour</small></p>
                    @if($objet->disponible)
                        <span class="badge badge-success">Disponible</span>
                    @else
                        <span class="badge badge-secondary">Indisponible</span>
                    @endif
                </div>
                @empty
                <p class="text-muted">Aucun objet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
