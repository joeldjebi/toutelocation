@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-calendar-check"></i> Détails de la réservation</h1>
    <a href="{{ route('super-admin.reservations.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations de la réservation</h6>
            </div>
            <div class="card-body">
                <p><strong>Objet :</strong> {{ $reservation->objet->nom }}</p>
                <p><strong>Catégorie :</strong> {{ $reservation->objet->categorie->nom }}</p>
                <p><strong>Loueur :</strong> {{ $reservation->objet->admin->nom_structure }}</p>
                <p><strong>Date début :</strong> {{ $reservation->date_debut->format('d/m/Y') }}</p>
                <p><strong>Date fin :</strong> {{ $reservation->date_fin->format('d/m/Y') }}</p>
                <p><strong>Statut :</strong> <span class="badge badge-{{ $reservation->statut }}">{{ ucfirst($reservation->statut) }}</span></p>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations du client</h6>
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> {{ $reservation->user->nom ?? $reservation->nom }}</p>
                <p><strong>Prénom :</strong> {{ $reservation->user->prenoms ?? $reservation->prenoms }}</p>
                <p><strong>Email :</strong> {{ $reservation->user->email ?? $reservation->email }}</p>
                <p><strong>Téléphone :</strong> {{ $reservation->user->telephone ?? $reservation->telephone ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>

@if($reservation->litiges->count() > 0)
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-danger">Litiges associés</h6>
    </div>
    <div class="card-body">
        @foreach($reservation->litiges as $litige)
        <div class="border-bottom pb-3 mb-3">
            <strong>{{ $litige->sujet }}</strong>
            <p class="mb-1">{{ $litige->description }}</p>
            <span class="badge badge-{{ $litige->statut }}">{{ ucfirst($litige->statut) }}</span>
        </div>
        @endforeach
    </div>
</div>
@endif

@include('super-admin.layouts.footer')
