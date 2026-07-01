@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user"></i> Détails de l'utilisateur</h1>
    <a href="{{ route('super-admin.users.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations personnelles</h6>
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> {{ $user->nom }}</p>
                <p><strong>Prénom :</strong> {{ $user->prenoms }}</p>
                <p><strong>Email :</strong> {{ $user->email }}</p>
                <p><strong>Téléphone :</strong> {{ $user->telephone ?? 'N/A' }}</p>
                <p><strong>Inscrit le :</strong> {{ $user->created_at->format('d/m/Y à H:i') }}</p>
            </div>
        </div>

        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
            </div>
            <div class="card-body">
                <p><strong>Total réservations :</strong> {{ $stats['total_reservations'] }}</p>
                <p><strong>Réservations actives :</strong> {{ $stats['reservations_actives'] }}</p>
                <p><strong>Total litiges :</strong> {{ $stats['total_litiges'] }}</p>
                <p><strong>Litiges ouverts :</strong> {{ $stats['litiges_ouverts'] }}</p>
                <p><strong>Total avis :</strong> {{ $stats['total_avis'] }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Réservations récentes</h6>
            </div>
            <div class="card-body">
                @forelse($user->reservations->take(10) as $reservation)
                <div class="border-bottom pb-3 mb-3">
                    <strong>{{ $reservation->objet->nom }}</strong>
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
