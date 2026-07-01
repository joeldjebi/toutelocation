@include('admin.layouts.header')

<style>
    .pagination {
        margin-bottom: 0;
    }
    .page-link {
        color: #5a5c69;
        border-color: #e3e6f0;
        padding: 0.5rem 0.75rem;
        transition: all 0.2s;
    }
    .page-link:hover {
        color: #3a3b45;
        background-color: #eaecf4;
        border-color: #d1d3e2;
    }
    .page-item.active .page-link {
        background-color: #4e73df;
        border-color: #4e73df;
        color: white;
        font-weight: 600;
    }
    .page-item.disabled .page-link {
        color: #858796;
        background-color: #fff;
        border-color: #e3e6f0;
        cursor: not-allowed;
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
    .reservation-group {
        border-left: 4px solid #4e73df;
        background-color: #f8f9fc;
    }
    .reservation-group-header {
        background-color: #4e73df;
        color: white;
        padding: 0.75rem 1rem;
        font-weight: 600;
        margin: -1rem -1rem 1rem -1rem;
    }
    .reservation-group-item {
        border-bottom: 1px solid #e3e6f0;
        padding: 1rem 0;
    }
    .reservation-group-item:last-child {
        border-bottom: none;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Réservations</h1>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filtres</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reservations.index') }}">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Rechercher</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Nom, prénoms, email..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Statut</label>
                        <select name="statut" class="form-control">
                            <option value="">Tous les statuts</option>
                            <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="confirmee" {{ request('statut') == 'confirmee' ? 'selected' : '' }}>Confirmée</option>
                            <option value="annulee" {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Objet</label>
                        <select name="objet_id" class="form-control">
                            <option value="">Tous les objets</option>
                            @foreach($objets as $objet)
                                <option value="{{ $objet->id }}" {{ request('objet_id') == $objet->id ? 'selected' : '' }}>
                                    {{ $objet->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search"></i> Filtrer
                        </button>
                    </div>
                </div>
            </div>
            @if(request()->anyFilled(['search', 'statut', 'objet_id']))
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-times"></i> Réinitialiser
                </a>
            @endif
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des réservations</h6>
    </div>
    <div class="card-body">
        @if($groupedReservations->count() > 0)
            @foreach($groupedReservations as $groupeId => $groupeReservations)
                @php
                    $firstReservation = $groupeReservations->first();
                    $isMultiple = $groupeReservations->count() > 1;
                @endphp
                <div class="card shadow-sm mb-3 {{ $isMultiple ? 'reservation-group' : '' }}" style="{{ $isMultiple ? 'border-left: 4px solid #4e73df;' : '' }}">
                    @if($isMultiple)
                        <div class="card-header reservation-group-header">
                            <i class="fas fa-layer-group"></i> Commande groupée ({{ $groupeReservations->count() }} objet(s)) - {{ $firstReservation->created_at->format('d/m/Y à H:i') }}
                        </div>
                    @endif
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Client</th>
                                        <th>Objet</th>
                                        <th>Période</th>
                                        <th>Contact</th>
                                        <th>Statut</th>
                                        <th>Date de demande</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groupeReservations as $reservation)
                                        <tr>
                                            <td>#{{ $reservation->id }}</td>
                                            <td>
                                                <strong>{{ $reservation->nom }} {{ $reservation->prenoms }}</strong>
                                                @if($reservation->user)
                                                    <br><small class="text-muted"><i class="fas fa-user-check"></i> Compte créé</small>
                                                @elseif($reservation->admin)
                                                    <br><small class="text-muted"><i class="fas fa-store"></i> Loueur (client)</small>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.objets.show', $reservation->objet) }}" class="text-primary">
                                                    {{ $reservation->objet->nom }}
                                                </a>
                                            </td>
                                            <td>
                                                <strong>{{ $reservation->date_debut->format('d/m/Y') }}</strong><br>
                                                <small>au {{ $reservation->date_fin->format('d/m/Y') }}</small><br>
                                                <small class="text-muted">
                                                    ({{ $reservation->date_debut->diffInDays($reservation->date_fin) + 1 }} jour(s))
                                                </small>
                                            </td>
                                            <td>
                                                @php
                                                    $isOwnerAdmin = (int) ($reservation->objet->admin_id ?? 0) === (int) auth('admin')->id();
                                                    $modeleEco = $reservation->objet->admin->modele_economique ?? 'commission_prepayee';
                                                    $peutVoirContact = true;

                                                    if ($isOwnerAdmin) {
                                                        if ($modeleEco === 'paiement_client') {
                                                            $peutVoirContact = $reservation->statut === 'confirmee' && (bool) $reservation->paye;
                                                        } else {
                                                            // commission_prepayee (prépayé)
                                                            $peutVoirContact = $reservation->statut === 'confirmee';
                                                        }
                                                    }
                                                @endphp

                                                @if($peutVoirContact)
                                                    <i class="fas fa-envelope"></i> {{ $reservation->email }}<br>
                                                    <i class="fas fa-phone"></i> {{ $reservation->telephone }}
                                                @else
                                                    <span class="text-muted small">
                                                        <i class="fas fa-lock"></i>
                                                        @if($modeleEco === 'paiement_client')
                                                            Contact disponible après paiement du client.
                                                        @else
                                                            Contact disponible après confirmation.
                                                        @endif
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-statut badge-{{ $reservation->statut }}">
                                                    @if($reservation->statut == 'en_attente')
                                                        <i class="fas fa-clock"></i> En attente
                                                    @elseif($reservation->statut == 'confirmee')
                                                        <i class="fas fa-check"></i> Confirmée
                                                    @else
                                                        <i class="fas fa-times"></i> Annulée
                                                    @endif
                                                </span>
                                            </td>
                                            <td>{{ $reservation->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button"
                                                            class="btn btn-sm btn-info"
                                                            data-toggle="modal"
                                                            data-target="#modalReservation{{ $reservation->id }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    @if((int) $reservation->objet->admin_id === (int) auth('admin')->id())
                                                    @php
                                                        $factureExistant = \App\Models\Facture::where('reservation_id', $reservation->id)->exists();
                                                    @endphp
                                                    @if(!$factureExistant && $reservation->statut == 'confirmee')
                                                        <a href="{{ route('admin.factures.create', ['reservation_id' => $reservation->id]) }}"
                                                           class="btn btn-sm btn-primary"
                                                           title="Créer une facture">
                                                            <i class="fas fa-file-invoice"></i>
                                                        </a>
                                                    @elseif($factureExistant)
                                                        @php
                                                            $facture = \App\Models\Facture::where('reservation_id', $reservation->id)->first();
                                                        @endphp
                                                        <a href="{{ route('admin.factures.show', $facture) }}"
                                                           class="btn btn-sm btn-success"
                                                           title="Voir la facture">
                                                            <i class="fas fa-file-invoice-dollar"></i>
                                                        </a>
                                                    @endif
                                                    @endif
                                                    @if($reservation->statut == 'en_attente' && (int) $reservation->objet->admin_id === (int) auth('admin')->id())
                                                        <div class="btn-group" role="group">
                                                            <form action="{{ route('admin.reservations.updateStatut', $reservation) }}" method="POST" class="d-inline" id="form-confirm-{{ $reservation->id }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="statut" value="confirmee">
                                                                <button type="submit" class="btn btn-sm btn-success" title="Confirmer">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            </form>
                                                            <form action="{{ route('admin.reservations.updateStatut', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="statut" value="annulee">
                                                                <button type="submit" class="btn btn-sm btn-danger" title="Annuler">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    @elseif($reservation->statut == 'en_attente' && (int) $reservation->admin_id === (int) auth('admin')->id())
                                                        <span class="badge badge-secondary"><i class="fas fa-hourglass-half"></i> En attente du propriétaire</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Modal pour voir les détails -->
                                        <div class="modal fade" id="modalReservation{{ $reservation->id }}" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Détails de la réservation #{{ $reservation->id }}</h5>
                                            <button type="button" class="close" data-dismiss="modal">
                                                <span>&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <h6><strong>Informations client</strong></h6>
                                                    <p>
                                                        <strong>Nom :</strong> {{ $reservation->nom }} {{ $reservation->prenoms }}<br>
                                                        @php
                                                            $isOwnerAdmin = (int) ($reservation->objet->admin_id ?? 0) === (int) auth('admin')->id();
                                                            $modeleEco = $reservation->objet->admin->modele_economique ?? 'commission_prepayee';
                                                            $peutVoirContact = true;

                                                            if ($isOwnerAdmin) {
                                                                if ($modeleEco === 'paiement_client') {
                                                                    $peutVoirContact = $reservation->statut === 'confirmee' && (bool) $reservation->paye;
                                                                } else {
                                                                    $peutVoirContact = $reservation->statut === 'confirmee';
                                                                }
                                                            }
                                                        @endphp

                                                        @if($peutVoirContact)
                                                            <strong>Email :</strong> {{ $reservation->email }}<br>
                                                            <strong>Téléphone :</strong> {{ $reservation->telephone }}
                                                        @else
                                                            <span class="text-muted small">
                                                                <i class="fas fa-lock"></i>
                                                                @if($modeleEco === 'paiement_client')
                                                                    Contact disponible après paiement du client.
                                                                @else
                                                                    Contact disponible après confirmation.
                                                                @endif
                                                            </span>
                                                        @endif
                                                        @if($reservation->user)
                                                            <br><span class="badge badge-info"><i class="fas fa-user-check"></i> Compte utilisateur créé</span>
                                                        @elseif($reservation->admin)
                                                            <br><span class="badge badge-secondary"><i class="fas fa-store"></i> Loueur (client)</span>
                                                        @endif
                                                    </p>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6><strong>Objet réservé</strong></h6>
                                                    @if($reservation->objet->image)
                                                        <div class="mb-2">
                                                            <img src="/{{ $reservation->objet->image }}" alt="{{ $reservation->objet->nom }}" class="img-fluid rounded" style="max-height: 180px; object-fit: cover;">
                                                        </div>
                                                    @endif
                                                    <p class="mb-0">
                                                        <strong>Nom :</strong> {{ $reservation->objet->nom }}<br>
                                                        <strong>Catégorie :</strong> {{ $reservation->objet->categorie->nom }}<br>
                                                        <strong>Prix/jour :</strong> {{ number_format($reservation->objet->prix_location, 0) }} XOF
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <h6><strong>Période de location</strong></h6>
                                                    <p>
                                                        <strong>Début :</strong> {{ $reservation->date_debut->format('d/m/Y') }}<br>
                                                        <strong>Fin :</strong> {{ $reservation->date_fin->format('d/m/Y') }}<br>
                                                        <strong>Durée :</strong> {{ $reservation->date_debut->diffInDays($reservation->date_fin) + 1 }} jour(s)
                                                    </p>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6><strong>Récapitulatif</strong></h6>
                                                    <p>
                                                        <strong>Prix location :</strong> {{ number_format($reservation->objet->prix_location * ($reservation->date_debut->diffInDays($reservation->date_fin) + 1), 0) }} XOF<br>
                                                        @if($reservation->objet->prix_caution)
                                                            <strong>Caution :</strong> {{ number_format($reservation->objet->prix_caution, 0) }} XOF<br>
                                                        @endif
                                                        <strong>Statut :</strong>
                                                        <span class="badge badge-statut badge-{{ $reservation->statut }}">
                                                            @if($reservation->statut == 'en_attente')
                                                                En attente
                                                            @elseif($reservation->statut == 'confirmee')
                                                                Confirmée
                                                            @else
                                                                Annulée
                                                            @endif
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                            @if($reservation->message)
                                                <div class="mb-3">
                                                    <h6><strong>Message du client</strong></h6>
                                                    <p class="bg-light p-3 rounded">{{ $reservation->message }}</p>
                                                </div>
                                            @endif
                                            @if($reservation->photo_reception || $reservation->photo_fin || $reservation->avis)
                                                <div class="mb-3">
                                                    <h6><strong><i class="fas fa-camera"></i> Retour client</strong></h6>
                                                    @if($reservation->photo_reception)
                                                        <div class="mb-2">
                                                            <small class="text-muted">Photo réception :</small>
                                                            <a href="/{{ $reservation->photo_reception }}" target="_blank"><img src="/{{ $reservation->photo_reception }}" alt="" class="img-fluid rounded border" style="max-height: 100px;"></a>
                                                            @if($reservation->commentaire_reception)<p class="small mb-0 mt-1">{{ Str::limit($reservation->commentaire_reception, 80) }}</p>@endif
                                                        </div>
                                                    @endif
                                                    @if($reservation->photo_fin || $reservation->avis)
                                                        <div>
                                                            <small class="text-muted">Fin de location :</small>
                                                            @if($reservation->photo_fin)<a href="/{{ $reservation->photo_fin }}" target="_blank"><img src="/{{ $reservation->photo_fin }}" alt="" class="img-fluid rounded border mr-2" style="max-height: 100px;"></a>@endif
                                                            @if($reservation->avis)
                                                                <span class="text-warning">@for($i = 1; $i <= $reservation->avis->note; $i++)★@endfor</span> {{ $reservation->avis->note }}/5
                                                                @if($reservation->avis->commentaire)<p class="small mb-0 mt-1">{{ Str::limit($reservation->avis->commentaire, 80) }}</p>@endif
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                            <div>
                                                <small class="text-muted">
                                                    <strong>Date de demande :</strong> {{ $reservation->created_at->format('d/m/Y à H:i') }}
                                                </small>
                                            </div>
                                        </div>
                                        <div class="modal-footer flex-wrap">
                                            @if($reservation->statut == 'en_attente' && (int) $reservation->objet->admin_id === (int) auth('admin')->id())
                                                <form action="{{ route('admin.reservations.updateStatut', $reservation) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="statut" value="confirmee">
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-check"></i> Confirmer
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.reservations.updateStatut', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="statut" value="annulee">
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="fas fa-times"></i> Annuler
                                                    </button>
                                                </form>
                                            @elseif($reservation->statut == 'en_attente' && (int) $reservation->admin_id === (int) auth('admin')->id())
                                                <span class="text-muted"><i class="fas fa-info-circle"></i> En attente de la réponse du propriétaire</span>
                                            @endif
                                            @if($reservation->statut == 'confirmee' && (int) $reservation->objet->admin_id === (int) auth('admin')->id() && ($reservation->objet->admin->modele_economique ?? null) === 'paiement_client' && !$reservation->loueur_confirme_reception && ($reservation->cloturee_at || $reservation->photo_reception))
                                                <form action="{{ route('admin.reservations.confirmerReception', $reservation) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-info">
                                                        <i class="fas fa-check-double"></i> J'ai reçu l'objet intact
                                                    </button>
                                                </form>
                                            @elseif($reservation->statut == 'confirmee' && $reservation->loueur_confirme_reception)
                                                <span class="text-success small"><i class="fas fa-check-circle"></i> Réception confirmée</span>
                                            @endif

                                            @php
                                                $isOwner = (int) ($reservation->objet->admin_id ?? 0) === (int) auth('admin')->id();
                                            @endphp
                                            @if($reservation->statut == 'confirmee' && $isOwner && (($reservation->objet->admin->modele_economique ?? null) === 'paiement_client') && !$reservation->paye)
                                                <form action="{{ route('admin.reservations.verifierPaiementClient', $reservation) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-primary">
                                                        <i class="fas fa-sync-alt"></i> Vérifier paiement client
                                                    </button>
                                                </form>
                                            @endif

                                            @php $litigeExistant = ($reservationIdsAvecLitige ?? collect())->contains($reservation->id); @endphp
                                            @if($reservation->statut == 'confirmee' && (int) $reservation->objet->admin_id === (int) auth('admin')->id() && $reservation->cloturee_at && !$reservation->loueur_confirme_reception && !$litigeExistant)
                                                <a href="{{ route('admin.litiges.create', ['reservation_id' => $reservation->id]) }}" class="btn btn-warning">
                                                    <i class="fas fa-exclamation-triangle"></i> Ouvrir un litige
                                                </a>
                                            @elseif($reservation->statut == 'confirmee' && $litigeExistant)
                                                <span class="text-muted small"><i class="fas fa-info-circle"></i> Litige déjà ouvert</span>
                                            @endif
                                            <a href="{{ route('admin.reservations.show', $reservation) }}" class="btn btn-outline-primary">Voir la fiche</a>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                        </div>
                                    </div>
                                </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($isMultiple)
                            @php
                                $totalGroupe = 0;
                                $totalCautionGroupe = 0;
                                foreach ($groupeReservations as $res) {
                                    $jours = $res->date_debut->diffInDays($res->date_fin) + 1;
                                    $totalGroupe += $res->objet->prix_location * $jours;
                                    $totalCautionGroupe += $res->objet->prix_caution ?? 0;
                                }
                            @endphp
                            <div class="mt-3 p-3 bg-light rounded">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Total de la commande groupée :</strong>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <strong class="text-primary" style="font-size: 1.25rem;">
                                            {{ number_format($totalGroupe + $totalCautionGroupe, 0) }} XOF
                                        </strong>
                                        @if($totalCautionGroupe > 0)
                                            <br><small class="text-muted">(dont {{ number_format($totalCautionGroupe, 0) }} XOF de cautions)</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="d-flex justify-content-center mt-4">
                {{ $reservations->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-3x text-gray-300 mb-3"></i>
                <p class="text-gray-500">Aucune réservation trouvée.</p>
            </div>
        @endif
    </div>
</div>

@include('admin.layouts.footer')

