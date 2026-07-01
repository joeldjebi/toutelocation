@include('admin.layouts.header')

<style>
    .stat-card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: transform 0.2s, box-shadow 0.2s;
        border-left: 4px solid;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .stat-card.primary { border-left-color: #4e73df; }
    .stat-card.success { border-left-color: #1cc88a; }
    .stat-card.warning { border-left-color: #f6c23e; }
    .stat-card.danger { border-left-color: #e74a3b; }
    .stat-card.info { border-left-color: #36b9cc; }
    .stat-card.purple { border-left-color: #667eea; }

    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.3;
        float: right;
        margin-top: -0.5rem;
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #2d3748;
        margin: 0.5rem 0;
    }
    .stat-label {
        color: #718096;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .stat-change {
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }
    .stat-change.positive { color: #1cc88a; }
    .stat-change.negative { color: #e74a3b; }

    .badge-statut {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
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
            <i class="fas fa-tachometer-alt"></i> Tableau de bord
        </h1>
        <div>
            <span class="text-muted">Bienvenue, {{ Auth::guard('admin')->user()->nom }} !</span>
        </div>
    </div>

    {{-- Actions rapides --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt"></i> Actions rapides
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.objets.create') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-plus"></i> Ajouter un objet ou un service
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.reservations.index') }}" class="btn btn-success btn-block">
                                <i class="fas fa-calendar-check"></i> Voir les réservations
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.factures.index') }}" class="btn btn-warning btn-block">
                                <i class="fas fa-file-invoice"></i> Gérer les factures
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.litiges.index') }}" class="btn btn-danger btn-block">
                                <i class="fas fa-exclamation-triangle"></i> Litiges
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistiques principales --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card primary">
                <div class="stat-label">Objets au catalogue</div>
                <div class="stat-value">{{ $statsObjets['total'] }}</div>
                <div class="stat-change">
                    <i class="fas fa-check-circle"></i> {{ $statsObjets['disponibles'] }} disponibles
                </div>
                <i class="fas fa-box stat-icon" style="color: #4e73df;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card success">
                <div class="stat-label">Réservations</div>
                <div class="stat-value">{{ $statsReservations['total'] }}</div>
                <div class="stat-change">
                    <i class="fas fa-clock"></i> {{ $statsReservations['en_attente'] }} en attente
                </div>
                <i class="fas fa-calendar-check stat-icon" style="color: #1cc88a;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card warning">
                <div class="stat-label">Factures</div>
                <div class="stat-value">{{ $statsFactures['total'] }}</div>
                <div class="stat-change">
                    <i class="fas fa-check"></i> {{ $statsFactures['payees'] }} payées
                </div>
                <i class="fas fa-file-invoice stat-icon" style="color: #f6c23e;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card danger">
                <div class="stat-label">Litiges</div>
                <div class="stat-value">{{ $statsLitiges['total'] }}</div>
                <div class="stat-change">
                    <i class="fas fa-exclamation-triangle"></i> {{ $statsLitiges['ouverts'] + $statsLitiges['en_cours'] }} actifs
                </div>
                <i class="fas fa-exclamation-triangle stat-icon" style="color: #e74a3b;"></i>
            </div>
        </div>
    </div>

    {{-- Statistiques secondaires --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card info">
                <div class="stat-label">Revenus du mois</div>
                <div class="stat-value">{{ number_format($revenusMois, 0) }} XOF</div>
                @if($revenusMoisPrecedent > 0)
                    @php
                        $evolution = (($revenusMois - $revenusMoisPrecedent) / $revenusMoisPrecedent) * 100;
                    @endphp
                    <div class="stat-change {{ $evolution >= 0 ? 'positive' : 'negative' }}">
                        <i class="fas fa-arrow-{{ $evolution >= 0 ? 'up' : 'down' }}"></i>
                        {{ number_format(abs($evolution), 1) }}% vs mois précédent
                    </div>
                @endif
                <i class="fas fa-money-bill-wave stat-icon" style="color: #36b9cc;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card purple">
                <div class="stat-label">Total facturé</div>
                <div class="stat-value">{{ number_format($statsFactures['montant_total'], 0) }} XOF</div>
                <div class="stat-change">
                    <i class="fas fa-check-circle"></i> Toutes factures payées
                </div>
                <i class="fas fa-file-invoice-dollar stat-icon" style="color: #667eea;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card success">
                <div class="stat-label">Note moyenne</div>
                <div class="stat-value">{{ $statsAvis['note_moyenne'] }}/5</div>
                <div class="stat-change">
                    <i class="fas fa-star"></i> {{ $statsAvis['approuves'] }} avis approuvés
                </div>
                <i class="fas fa-star stat-icon" style="color: #1cc88a;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card warning">
                <div class="stat-label">Litiges urgents</div>
                <div class="stat-value">{{ $statsLitiges['urgents'] }}</div>
                <div class="stat-change">
                    <i class="fas fa-exclamation-circle"></i> Nécessitent attention
                </div>
                <i class="fas fa-exclamation-circle stat-icon" style="color: #f6c23e;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card purple">
                <div class="stat-label">Reversements (virements)</div>
                <div class="stat-value">{{ $statsReversements['total_count'] }}</div>
                <div class="stat-change">
                    <i class="fas fa-money-bill-wave"></i> {{ number_format($statsReversements['total_montant'], 0) }} XOF total
                </div>
                <i class="fas fa-exchange-alt stat-icon" style="color: #667eea;"></i>
            </div>
        </div>
    </div>

    {{-- Historique des reversements --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history"></i> Historique des reversements (virements)
                    </h6>
                </div>
                <div class="card-body">
                    @if($reversementsRecents->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Résa</th>
                                        <th>Objet</th>
                                        <th>Type</th>
                                        <th>Numéro</th>
                                        <th>Opérateur</th>
                                        <th>Montant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reversementsRecents as $op)
                                        <tr>
                                            <td>{{ $op->created_at->format('d/m/Y H:i') }}</td>
                                            <td>#{{ $op->reservation_id }}</td>
                                            <td>{{ $op->reservation?->objet?->nom ?? '—' }}</td>
                                            <td>
                                                @if($op->type === 'location')
                                                    <span class="badge badge-success">Location</span>
                                                @else
                                                    <span class="badge badge-info">Caution</span>
                                                @endif
                                            </td>
                                            <td>{{ $op->numero }}</td>
                                            <td>{{ $op->operateur }}</td>
                                            <td>{{ number_format($op->montant, 0, ',', ' ') }} XOF</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p class="small text-muted mb-0 mt-2">Stats : {{ $statsReversements['location_count'] }} virement(s) location ({{ number_format($statsReversements['location_montant'], 0) }} XOF), {{ $statsReversements['caution_count'] }} caution(s) ({{ number_format($statsReversements['caution_montant'], 0) }} XOF).</p>
                    @else
                        <p class="text-center text-muted mb-0">Aucun reversement enregistré.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Réservations récentes --}}
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-clock"></i> Dernières réservations
                    </h6>
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-eye"></i> Voir tout
                    </a>
                </div>
                <div class="card-body">
                    @if($reservationsRecentes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Objet</th>
                                        <th>Client</th>
                                        <th>Période</th>
                                        <th>Statut</th>
                                        <th>Date création</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reservationsRecentes as $reservation)
                                        <tr>
                                            <td>#{{ $reservation->id }}</td>
                                            <td>
                                                <strong>{{ $reservation->objet->nom }}</strong>
                                                @if($reservation->objet->categorie)
                                                    <br><small class="text-muted">{{ $reservation->objet->categorie->nom }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($reservation->user)
                                                    <strong>{{ $reservation->user->nom }} {{ $reservation->user->prenoms }}</strong>
                                                    <br><small class="text-muted"><i class="fas fa-user-check"></i> Compte créé</small>
                                                @else
                                                    <strong>{{ $reservation->nom }} {{ $reservation->prenoms }}</strong>
                                                @endif
                                                <br><small class="text-muted">{{ $reservation->email }}</small>
                                            </td>
                                            <td>
                                                <strong>{{ $reservation->date_debut->format('d/m/Y') }}</strong>
                                                <br><small>au {{ $reservation->date_fin->format('d/m/Y') }}</small>
                                                <br><small class="text-muted">
                                                    ({{ $reservation->date_debut->diffInDays($reservation->date_fin) + 1 }} jour(s))
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge-statut badge-{{ $reservation->statut }}">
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
                                                <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-muted">Aucune réservation récente</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.layouts.footer')
