@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-exclamation-triangle"></i> Détails du litige</h1>
    <a href="{{ route('super-admin.litiges.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations du litige</h6>
            </div>
            <div class="card-body">
                <h4>{{ $litige->sujet }}</h4>
                <p><strong>Description :</strong></p>
                <p>{{ $litige->description }}</p>
                
                <div class="mt-3">
                    <p><strong>Statut :</strong> 
                        @if($litige->statut == 'ouvert')
                            <span class="badge badge-primary">Ouvert</span>
                        @elseif($litige->statut == 'en_cours')
                            <span class="badge badge-warning">En cours</span>
                        @elseif($litige->statut == 'resolu')
                            <span class="badge badge-success">Résolu</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst($litige->statut) }}</span>
                        @endif
                    </p>
                    <p><strong>Priorité :</strong> 
                        @if($litige->priorite == 'urgente')
                            <span class="badge badge-danger">Urgent</span>
                        @else
                            <span class="badge badge-secondary">Normale</span>
                        @endif
                    </p>
                    <p><strong>Date d'ouverture :</strong> {{ $litige->date_ouverture->format('d/m/Y à H:i') }}</p>
                    @if($litige->date_resolution)
                        <p><strong>Date de résolution :</strong> {{ $litige->date_resolution->format('d/m/Y à H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>

        @if($litige->messages->count() > 0)
        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Messages</h6>
            </div>
            <div class="card-body">
                @foreach($litige->messages as $message)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $message->user->nom ?? 'Admin' }} {{ $message->user->prenoms ?? '' }}</strong>
                        <small class="text-muted">{{ $message->created_at->format('d/m/Y à H:i') }}</small>
                    </div>
                    <p class="mb-0 mt-2">{{ $message->message }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Réservation associée</h6>
            </div>
            <div class="card-body">
                @if($litige->reservation)
                    <p><strong>Objet :</strong> {{ $litige->reservation->objet->nom }}</p>
                    <p><strong>Dates :</strong> {{ $litige->reservation->date_debut->format('d/m/Y') }} - {{ $litige->reservation->date_fin->format('d/m/Y') }}</p>
                    <p><strong>Statut :</strong> 
                        @php
                            $statut = $litige->reservation->statut;
                            $badgeClass = 'badge-secondary';
                            if($statut == 'confirmee') $badgeClass = 'badge-success';
                            elseif($statut == 'en_attente') $badgeClass = 'badge-warning';
                            elseif($statut == 'annulee') $badgeClass = 'badge-danger';
                            elseif($statut == 'terminee') $badgeClass = 'badge-info';
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($statut) }}</span>
                    </p>
                @else
                    <p class="text-muted">Aucune réservation associée</p>
                @endif
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Client</h6>
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> {{ $litige->user->prenoms ?? '' }} {{ $litige->user->nom ?? '' }}</p>
                <p><strong>Email :</strong> {{ $litige->user->email ?? 'N/A' }}</p>
                <p><strong>Téléphone :</strong> {{ $litige->user->telephone ?? 'N/A' }}</p>
            </div>
        </div>

        @if($litige->reservation && $litige->reservation->objet)
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Loueur</h6>
            </div>
            <div class="card-body">
                <p><strong>Structure :</strong> {{ $litige->reservation->objet->admin->nom_structure }}</p>
                <p><strong>Email :</strong> {{ $litige->reservation->objet->admin->email }}</p>
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
