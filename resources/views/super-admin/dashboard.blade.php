@include('super-admin.layouts.header')

<style>
    .stat-card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: transform 0.2s, box-shadow 0.2s;
        border-left: 4px solid;
        position: relative;
        overflow: hidden;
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
    .stat-card.orange { border-left-color: #fd7e14; }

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

    .chart-container {
        position: relative;
        width: 100%;
        height: 350px;
        padding: 1.5rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    
    .chart-container canvas {
        max-width: 100% !important;
        max-height: calc(100% - 60px) !important;
        width: 100% !important;
        height: auto !important;
    }
    
    .chart-container h5 {
        margin-bottom: 1rem;
        font-size: 1rem;
        font-weight: 600;
        color: #2d3748;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    @media (max-width: 768px) {
        .chart-container {
            height: 280px;
            padding: 1rem;
        }
        
        .chart-container h5 {
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }
    }

    .activity-item {
        padding: 0.75rem;
        border-bottom: 1px solid #e2e8f0;
        transition: background-color 0.2s;
    }
    .activity-item:hover {
        background-color: #f7fafc;
    }
    .activity-item:last-child {
        border-bottom: none;
    }

    .badge-statut {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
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
    .badge-terminee {
        background-color: #36b9cc;
        color: white;
    }
    .badge-urgent {
        background-color: #e74a3b;
        color: white;
    }
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-crown"></i> Super Admin - Vue d'ensemble globale
        </h1>
        <div>
            <span class="text-muted">Bienvenue, {{ Auth::guard('super_admin')->user()->nom }} {{ Auth::guard('super_admin')->user()->prenoms }} !</span>
        </div>
    </div>

    {{-- Statistiques principales --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card primary">
                <div class="stat-label">Total Utilisateurs</div>
                <div class="stat-value">{{ number_format($statsUsers['total']) }}</div>
                <div class="stat-change positive">
                    <i class="fas fa-user-plus"></i> {{ $statsUsers['nouveaux_mois'] }} nouveaux ce mois
                </div>
                <i class="fas fa-users stat-icon" style="color: #4e73df;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card success">
                <div class="stat-label">Total Loueurs</div>
                <div class="stat-value">{{ number_format($statsAdmins['total']) }}</div>
                <div class="stat-change positive">
                    <i class="fas fa-store"></i> {{ $statsAdmins['nouveaux_mois'] }} nouveaux ce mois
                </div>
                <i class="fas fa-user-tie stat-icon" style="color: #1cc88a;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card warning">
                <div class="stat-label">Total Objets</div>
                <div class="stat-value">{{ number_format($statsObjets['total']) }}</div>
                <div class="stat-change">
                    <i class="fas fa-check-circle"></i> {{ $statsObjets['disponibles'] }} disponibles
                </div>
                <i class="fas fa-box stat-icon" style="color: #f6c23e;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card info">
                <div class="stat-label">Total Réservations</div>
                <div class="stat-value">{{ number_format($statsReservations['total']) }}</div>
                <div class="stat-change">
                    <i class="fas fa-clock"></i> {{ $statsReservations['en_attente'] }} en attente
                </div>
                <i class="fas fa-calendar-check stat-icon" style="color: #36b9cc;"></i>
            </div>
        </div>
    </div>

    {{-- Statistiques secondaires --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card purple">
                <div class="stat-label">Revenus Totaux</div>
                <div class="stat-value">{{ number_format($statsFactures['montant_total'], 0) }} XOF</div>
                <div class="stat-change {{ $evolutionRevenus >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-{{ $evolutionRevenus >= 0 ? 'arrow-up' : 'arrow-down' }}"></i> 
                    {{ number_format(abs($evolutionRevenus), 1) }}% vs mois précédent
                </div>
                <i class="fas fa-file-invoice-dollar stat-icon" style="color: #667eea;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card success">
                <div class="stat-label">Revenus du Mois</div>
                <div class="stat-value">{{ number_format($statsFactures['montant_mois'], 0) }} XOF</div>
                <div class="stat-change">
                    <i class="fas fa-check-circle"></i> {{ $statsFactures['payees'] }} factures payées
                </div>
                <i class="fas fa-chart-line stat-icon" style="color: #1cc88a;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card orange">
                <div class="stat-label">Solde Jeko (wallet)</div>
                @if($jekoBalance !== null)
                    {{-- Jeko renvoie le solde en centimes (ex: 12345 => 123,45 XOF) --}}
                    <div class="stat-value">
                        {{ number_format(((float) ($jekoBalance['amount'] ?? 0)) / 100, 0, ',', ' ') }} {{ $jekoBalance['currency'] }}
                    </div>
                    <div class="stat-change"><i class="fas fa-wallet"></i> Solde plateforme Jeko</div>
                @else
                    <div class="stat-value text-muted">—</div>
                    <div class="stat-change"><i class="fas fa-exclamation-triangle"></i> Non disponible</div>
                @endif
                <i class="fas fa-money-bill-wave stat-icon" style="color: #fd7e14;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card danger">
                <div class="stat-label">Litiges Urgents</div>
                <div class="stat-value">{{ $statsLitiges['urgents'] }}</div>
                <div class="stat-change">
                    <i class="fas fa-exclamation-circle"></i> Nécessitent attention
                </div>
                <i class="fas fa-exclamation-triangle stat-icon" style="color: #e74a3b;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card orange">
                <div class="stat-label">Note Moyenne</div>
                <div class="stat-value">{{ $statsAvis['note_moyenne'] }}/5</div>
                <div class="stat-change">
                    <i class="fas fa-star"></i> {{ $statsAvis['approuves'] }} avis approuvés
                </div>
                <i class="fas fa-star stat-icon" style="color: #fd7e14;"></i>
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

    {{-- Historique des reversements (Super Admin) --}}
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
                                        <th>Loueur</th>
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
                                            <td>{{ $op->reservation?->objet?->admin?->nom_structure ?? '—' }}</td>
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
                        <p class="small text-muted mb-0 mt-2">Stats globales : {{ $statsReversements['location_count'] }} virement(s) location ({{ number_format($statsReversements['location_montant'], 0) }} XOF), {{ $statsReversements['caution_count'] }} caution(s) ({{ number_format($statsReversements['caution_montant'], 0) }} XOF).</p>
                    @else
                        <p class="text-center text-muted mb-0">Aucun reversement enregistré.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Graphiques et statistiques détaillées --}}
    <div class="row mb-4">
        <div class="col-xl-6 mb-4">
            <div class="chart-container">
                <h5><i class="fas fa-chart-line"></i> Évolution des Réservations (7 derniers jours)</h5>
                <div style="position: relative; height: calc(100% - 60px); width: 100%;">
                    <canvas id="reservationsChart7Jours"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-6 mb-4">
            <div class="chart-container">
                <h5><i class="fas fa-chart-bar"></i> Évolution des Revenus (7 derniers jours)</h5>
                <div style="position: relative; height: calc(100% - 60px); width: 100%;">
                    <canvas id="revenusChart7Jours"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-xl-6 mb-4">
            <div class="chart-container">
                <h5><i class="fas fa-chart-pie"></i> Répartition des Objets par Catégorie</h5>
                <div style="position: relative; height: calc(100% - 60px); width: 100%;">
                    <canvas id="objetsParCategorieChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-6 mb-4">
            <div class="chart-container">
                <h5 class="mb-3"><i class="fas fa-trophy"></i> Top 5 Loueurs</h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Rang</th>
                                <th>Loueur</th>
                                <th>Réservations</th>
                                <th>Objets</th>
                                <th>Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topLoueurs as $index => $loueur)
                            <tr>
                                <td><strong>#{{ $index + 1 }}</strong></td>
                                <td>
                                    <div><strong>{{ $loueur['nom'] }}</strong></div>
                                    <small class="text-muted">{{ $loueur['structure'] }}</small>
                                </td>
                                <td><span class="badge badge-success">{{ $loueur['reservations_count'] }}</span></td>
                                <td>{{ $loueur['objets_count'] }}</td>
                                <td>{{ number_format($loueur['balance'], 0) }} XOF</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Activités récentes --}}
    <div class="row">
        <div class="col-xl-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar-check"></i> Dernières Réservations
                    </h6>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @forelse($reservationsRecentes as $reservation)
                    <div class="activity-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div style="flex: 1;">
                                <strong>{{ $reservation->objet->nom }}</strong>
                                <div class="text-muted small">
                                    <i class="fas fa-user"></i> {{ $reservation->user->nom ?? $reservation->nom }} {{ $reservation->user->prenoms ?? $reservation->prenoms }}
                                </div>
                                <div class="text-muted small">
                                    <i class="fas fa-store"></i> {{ $reservation->objet->admin->nom_structure }}
                                </div>
                                <div class="text-muted small">
                                    <i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                                </div>
                            </div>
                            <div>
                                <span class="badge badge-statut badge-{{ $reservation->statut }}">
                                    {{ ucfirst($reservation->statut) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center">Aucune réservation récente</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-user-plus"></i> Nouveaux Utilisateurs
                    </h6>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @forelse($usersRecents as $user)
                    <div class="activity-item">
                        <div>
                            <strong>{{ $user->prenoms }} {{ $user->nom }}</strong>
                            <div class="text-muted small">
                                <i class="fas fa-envelope"></i> {{ $user->email }}
                            </div>
                            <div class="text-muted small">
                                <i class="fas fa-phone"></i> {{ $user->telephone }}
                            </div>
                            <div class="text-muted small">
                                <i class="fas fa-calendar"></i> Inscrit le {{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center">Aucun nouvel utilisateur</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">
                        <i class="fas fa-exclamation-triangle"></i> Litiges Urgents
                    </h6>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @forelse($litigesUrgents as $litige)
                    <div class="activity-item">
                        <div>
                            <strong>{{ $litige->reservation->objet->nom ?? 'N/A' }}</strong>
                            <div class="text-muted small">
                                <i class="fas fa-user"></i> {{ $litige->user->prenoms }} {{ $litige->user->nom }}
                            </div>
                            <div class="text-muted small">
                                <i class="fas fa-store"></i> {{ $litige->reservation->objet->admin->nom_structure ?? 'N/A' }}
                            </div>
                            <div class="mt-2">
                                <span class="badge badge-urgent">URGENT</span>
                                <span class="badge badge-statut badge-{{ $litige->statut }}">
                                    {{ ucfirst($litige->statut) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center">Aucun litige urgent</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Nouveaux objets --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-box"></i> Nouveaux Objets Ajoutés
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Objet</th>
                                    <th>Catégorie</th>
                                    <th>Loueur</th>
                                    <th>Prix</th>
                                    <th>Disponibilité</th>
                                    <th>Date d'ajout</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($objetsRecents as $objet)
                                <tr>
                                    <td><strong>{{ $objet->nom }}</strong></td>
                                    <td>{{ $objet->categorie->nom ?? 'N/A' }}</td>
                                    <td>{{ $objet->admin->nom_structure }}</td>
                                    <td>{{ number_format($objet->prix_location, 0) }} XOF/jour</td>
                                    <td>
                                        @if($objet->disponible)
                                            <span class="badge badge-success">Disponible</span>
                                        @else
                                            <span class="badge badge-danger">Indisponible</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($objet->created_at)->format('d/m/Y H:i') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Aucun nouvel objet</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Graphique des réservations (7 derniers jours)
    const reservationsCtx = document.getElementById('reservationsChart7Jours');
    new Chart(reservationsCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($reservations7Jours, 'date')) !!},
            datasets: [{
                label: 'Réservations',
                data: {!! json_encode(array_column($reservations7Jours, 'count')) !!},
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Graphique des revenus (7 derniers jours)
    const revenusCtx = document.getElementById('revenusChart7Jours');
    new Chart(revenusCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($revenus7Jours, 'date')) !!},
            datasets: [{
                label: 'Revenus (XOF)',
                data: {!! json_encode(array_column($revenus7Jours, 'montant')) !!},
                backgroundColor: '#1cc88a',
                borderColor: '#1cc88a',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR').format(value) + ' XOF';
                        }
                    }
                }
            }
        }
    });

    // Graphique des objets par catégorie
    const objetsCtx = document.getElementById('objetsParCategorieChart');
    new Chart(objetsCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_column($objetsParCategorie->toArray(), 'nom')) !!},
            datasets: [{
                data: {!! json_encode(array_column($objetsParCategorie->toArray(), 'count')) !!},
                backgroundColor: [
                    '#4e73df', '#1cc88a', '#f6c23e', '#e74a3b', '#36b9cc',
                    '#667eea', '#fd7e14', '#6f42c1', '#20c997', '#17a2b8'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
