@include('admin.layouts.header')

<style>
    .reservation-detail-card {
        background: white;
        border-radius: 8px;
        padding: 2rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 1.5rem;
    }
    .reservation-header {
        background: #d71514;
        color: white;
        padding: 2rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }
    .info-section {
        margin-bottom: 2rem;
    }
    .info-section h5 {
        color: #2d3748;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
    }
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        color: #718096;
        font-weight: 500;
    }
    .info-value {
        color: #2d3748;
        font-weight: 600;
    }
    .badge-statut {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
    .badge-en_attente {
        background-color: #f6c23e;
        color: #1f2937;
    }
    .badge-confirmee {
        background-color: #1cc88a;
        color: white;
    }
    .badge-annulee {
        background-color: #e74a3b;
        color: white;
    }
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-check"></i> Détails de la réservation
        </h1>
        <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="reservation-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 style="margin: 0; color: white;">RÉSERVATION #{{ $reservation->id }}</h2>
                <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">
                    Créée le {{ $reservation->created_at->format('d/m/Y à H:i') }}
                </p>
            </div>
            <div class="col-md-4 text-right">
                <span class="badge-statut badge-{{ $reservation->statut }}" style="font-size: 1rem; padding: 0.75rem 1.5rem;">
                    @if($reservation->statut == 'en_attente')
                        <i class="fas fa-clock"></i> En attente
                    @elseif($reservation->statut == 'confirmee')
                        <i class="fas fa-check"></i> Confirmée
                    @else
                        <i class="fas fa-times"></i> Annulée
                    @endif
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="reservation-detail-card">
                <div class="info-section">
                    <h5><i class="fas fa-user"></i> Informations client</h5>
                    <div class="info-row">
                        <span class="info-label">Nom complet</span>
                        <span class="info-value">
                            @if($reservation->user)
                                {{ $reservation->user->nom }} {{ $reservation->user->prenoms }}
                                <span class="badge badge-info ml-2"><i class="fas fa-user-check"></i> Compte créé</span>
                            @elseif($reservation->admin)
                                {{ $reservation->nom }} {{ $reservation->prenoms }}
                                <span class="badge badge-secondary ml-2"><i class="fas fa-store"></i> Loueur (client)</span>
                            @else
                                {{ $reservation->nom }} {{ $reservation->prenoms }}
                            @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $reservation->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Téléphone</span>
                        <span class="info-value">{{ $reservation->telephone }}</span>
                    </div>
                </div>

                <div class="info-section">
                    <h5><i class="fas fa-box"></i> Objet réservé</h5>
                    <div class="info-row">
                        <span class="info-label">Nom</span>
                        <span class="info-value">
                            <a href="{{ route('admin.objets.show', $reservation->objet) }}" style="color: #4e73df;">
                                {{ $reservation->objet->nom }}
                            </a>
                        </span>
                    </div>
                    @if($reservation->objet->categorie)
                    <div class="info-row">
                        <span class="info-label">Catégorie</span>
                        <span class="info-value">{{ $reservation->objet->categorie->nom }}</span>
                    </div>
                    @endif
                    <div class="info-row">
                        <span class="info-label">Prix/jour</span>
                        <span class="info-value">{{ number_format($reservation->objet->prix_location, 0) }} XOF</span>
                    </div>
                    @if($reservation->objet->prix_caution)
                    <div class="info-row">
                        <span class="info-label">Caution</span>
                        <span class="info-value">{{ number_format($reservation->objet->prix_caution, 0) }} XOF</span>
                    </div>
                    @endif
                </div>

                <div class="info-section">
                    <h5><i class="fas fa-calendar-alt"></i> Période de location</h5>
                    <div class="info-row">
                        <span class="info-label">Date de début</span>
                        <span class="info-value">{{ $reservation->date_debut->format('d/m/Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Date de fin</span>
                        <span class="info-value">{{ $reservation->date_fin->format('d/m/Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Durée</span>
                        <span class="info-value">{{ $reservation->date_debut->diffInDays($reservation->date_fin) + 1 }} jour(s)</span>
                    </div>
                </div>

                @if($reservation->message)
                <div class="info-section">
                    <h5><i class="fas fa-comment"></i> Message du client</h5>
                    <div style="background: #f7fafc; padding: 1rem; border-radius: 6px; border-left: 4px solid #4e73df;">
                        <p style="margin: 0; color: #4a5568;">{{ $reservation->message }}</p>
                    </div>
                </div>
                @endif

                @if($reservation->photo_reception || $reservation->photo_fin || $reservation->avis)
                <div class="info-section">
                    <h5><i class="fas fa-camera"></i> Retour client (réception et fin de location)</h5>
                    @if($reservation->photo_reception)
                    <div class="mb-3">
                        <strong class="d-block mb-1 text-muted small">Photo à la réception</strong>
                        <a href="{{ asset($reservation->photo_reception) }}" target="_blank" rel="noopener">
                            <img src="{{ asset($reservation->photo_reception) }}" alt="Réception" class="img-fluid rounded border" style="max-height: 200px; object-fit: cover;">
                        </a>
                        @if($reservation->commentaire_reception)
                            <p class="mt-2 mb-0 small text-muted">{{ $reservation->commentaire_reception }}</p>
                        @endif
                    </div>
                    @endif
                    @if($reservation->photo_fin || $reservation->avis)
                    <div class="mb-3">
                        <strong class="d-block mb-1 text-muted small">Fin de location</strong>
                        @if($reservation->photo_fin)
                            <a href="{{ asset($reservation->photo_fin) }}" target="_blank" rel="noopener">
                                <img src="{{ asset($reservation->photo_fin) }}" alt="Fin de location" class="img-fluid rounded border" style="max-height: 200px; object-fit: cover;">
                            </a>
                        @endif
                        @if($reservation->avis)
                            <p class="mt-2 mb-1">
                                <strong>Note :</strong>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $reservation->avis->note ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                                {{ $reservation->avis->note }}/5
                            </p>
                            @if($reservation->avis->commentaire)
                                <p class="mb-0 small text-muted">{{ $reservation->avis->commentaire }}</p>
                            @endif
                        @elseif($reservation->commentaire_fin)
                            <p class="mb-0 small text-muted">{{ $reservation->commentaire_fin }}</p>
                        @endif
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="reservation-detail-card">
                <h5 style="color: #2d3748; margin-bottom: 1.5rem;"><i class="fas fa-calculator"></i> Récapitulatif</h5>

                @php
                    $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
                    $montantLocation = $reservation->objet->prix_location * $jours;
                    $montantCaution = $reservation->objet->prix_caution ?? 0;
                    $montantTotal = $montantLocation + $montantCaution;
                @endphp

                <div class="info-row">
                    <span class="info-label">Prix location ({{ $jours }} jour(s))</span>
                    <span class="info-value">{{ number_format($montantLocation, 0) }} XOF</span>
                </div>
                @if($montantCaution > 0)
                <div class="info-row">
                    <span class="info-label">Caution</span>
                    <span class="info-value">{{ number_format($montantCaution, 0) }} XOF</span>
                </div>
                @endif
                <div class="info-row" style="border-top: 2px solid #4e73df; padding-top: 1rem; margin-top: 0.5rem;">
                    <span class="info-label" style="font-size: 1.125rem; color: #2d3748;">Total</span>
                    <span class="info-value" style="font-size: 1.25rem; color: #4e73df;">{{ number_format($montantTotal, 0) }} XOF</span>
                </div>
            </div>

            <div class="reservation-detail-card">
                <h5 style="color: #2d3748; margin-bottom: 1.5rem;"><i class="fas fa-cog"></i> Actions</h5>

                @if($reservation->statut == 'en_attente')
                    <form action="{{ route('admin.reservations.updateStatut', $reservation) }}" method="POST" class="mb-2">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="statut" value="confirmee">
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-check"></i> Confirmer la réservation
                        </button>
                    </form>
                    <form action="{{ route('admin.reservations.updateStatut', $reservation) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="statut" value="annulee">
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-times"></i> Annuler la réservation
                        </button>
                    </form>
                @elseif($reservation->statut == 'confirmee')
                    @php
                        $factureExistant = \App\Models\Facture::where('reservation_id', $reservation->id)->exists();
                        $dateFinPlus24h = $reservation->date_fin->copy()->addHours(24);
                        $peutCloturer = !$reservation->cloturee_at && now()->gte($dateFinPlus24h);
                    @endphp
                    @if($reservation->objet->admin->modele_economique === 'paiement_client')
                        @if(!$reservation->loueur_confirme_reception && ($reservation->cloturee_at || $reservation->photo_reception))
                            <p class="small text-muted mb-2">Une fois le client a clôturé la location, confirmez ici que vous avez bien reçu l'objet loué intact. Cela permet de débloquer le reversement de la caution au client.</p>
                            <form action="{{ route('admin.reservations.confirmerReception', $reservation) }}" method="POST" class="mb-2">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-info btn-block">
                                    <i class="fas fa-check-double"></i> J'ai reçu l'objet intact – Confirmer la réception
                                </button>
                            </form>
                        @elseif($reservation->loueur_confirme_reception)
                            <p class="text-success small mb-0"><i class="fas fa-check-circle"></i> Réception de l'objet confirmée par vos soins.</p>
                        @elseif(!$reservation->cloturee_at)
                            <p class="small text-muted mb-0">Le client n'a pas encore clôturé la location. Vous pourrez confirmer la réception une fois la location clôturée.</p>
                        @endif
                        @if($peutCloturer)
                            <form action="{{ route('admin.reservations.cloturerParProprietaire', $reservation) }}" method="POST" class="mb-2" onsubmit="return confirm('Clôturer cette réservation (client n\'a pas clôturé) ?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-warning btn-block">
                                    <i class="fas fa-lock"></i> Clôturer (client absent)
                                </button>
                            </form>
                        @endif
                    @else
                        @if(!$factureExistant)
                            <a href="{{ route('admin.factures.create', ['reservation_id' => $reservation->id]) }}" class="btn btn-primary btn-block mb-2">
                                <i class="fas fa-file-invoice"></i> Créer une facture
                            </a>
                        @else
                            @php
                                $facture = \App\Models\Facture::where('reservation_id', $reservation->id)->first();
                            @endphp
                            <a href="{{ route('admin.factures.show', $facture) }}" class="btn btn-success btn-block mb-2">
                                <i class="fas fa-file-invoice-dollar"></i> Voir la facture
                            </a>
                        @endif
                    @endif
                @endif

                <a href="{{ route('admin.objets.show', $reservation->objet) }}" class="btn btn-info btn-block">
                    <i class="fas fa-box"></i> Voir l'objet
                </a>
            </div>
        </div>
    </div>
</div>

@include('admin.layouts.footer')

