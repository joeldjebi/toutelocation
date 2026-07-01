@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-star"></i> Détails de l'avis</h1>
    <a href="{{ route('super-admin.avis.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Avis</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Note :</strong>
                    <div class="star-rating" style="font-size: 1.5rem;">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star{{ $i <= $avi->note ? '' : '-o' }}"></i>
                        @endfor
                        <span class="ml-2">({{ $avi->note }}/5)</span>
                    </div>
                </div>
                
                <p><strong>Commentaire :</strong></p>
                <p>{{ $avi->commentaire }}</p>
                
                <div class="mt-3">
                    <p><strong>Statut :</strong> 
                        @if($avi->approuve)
                            <span class="badge badge-success">Approuvé</span>
                        @else
                            <span class="badge badge-warning">En attente</span>
                        @endif
                    </p>
                    <p><strong>Date :</strong> {{ $avi->created_at->format('d/m/Y à H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Objet</h6>
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> {{ $avi->objet->nom }}</p>
                <p><strong>Catégorie :</strong> {{ $avi->objet->categorie->nom }}</p>
                <p><strong>Loueur :</strong> {{ $avi->objet->admin->nom_structure }}</p>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Client</h6>
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> {{ $avi->user->prenoms ?? '' }} {{ $avi->user->nom ?? '' }}</p>
                <p><strong>Email :</strong> {{ $avi->user->email ?? 'N/A' }}</p>
            </div>
        </div>

        @if($avi->reservation)
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Réservation</h6>
            </div>
            <div class="card-body">
                <p><strong>Dates :</strong> {{ $avi->reservation->date_debut->format('d/m/Y') }} - {{ $avi->reservation->date_fin->format('d/m/Y') }}</p>
                <p><strong>Statut :</strong> 
                    @php
                        $statut = $avi->reservation->statut;
                        $badgeClass = 'badge-secondary';
                        if($statut == 'confirmee') $badgeClass = 'badge-success';
                        elseif($statut == 'en_attente') $badgeClass = 'badge-warning';
                        elseif($statut == 'annulee') $badgeClass = 'badge-danger';
                        elseif($statut == 'terminee') $badgeClass = 'badge-info';
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($statut) }}</span>
                </p>
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
