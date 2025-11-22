@include('admin.layouts.header')

<style>
    .stats-card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 1.5rem;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    .stat-item {
        text-align: center;
        padding: 1rem;
        background: #f8f9fc;
        border-radius: 6px;
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #4e73df;
        margin-bottom: 0.25rem;
    }
    .stat-label {
        color: #5a5c69;
        font-size: 0.875rem;
    }
    .filters-card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .badge-statut {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
    .badge-en_attente {
        background-color: #f6c23e;
        color: #1f2937;
    }
    .badge-payee {
        background-color: #1cc88a;
        color: white;
    }
    .badge-annulee {
        background-color: #e74a3b;
        color: white;
    }
    .badge-rembourse {
        background-color: #858796;
        color: white;
    }
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-file-invoice"></i> Gestion des factures
        </h1>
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

    {{-- Statistiques --}}
    <div class="stats-card">
        <h4 style="margin-bottom: 1rem; color: #5a5c69;">Statistiques</h4>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value">{{ $stats['total'] }}</div>
                <div class="stat-label">Total factures</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" style="color: #1cc88a;">{{ $stats['payees'] }}</div>
                <div class="stat-label">Payées</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" style="color: #f6c23e;">{{ $stats['en_attente'] }}</div>
                <div class="stat-label">En attente</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" style="color: #4e73df;">{{ number_format($stats['montant_total'], 0) }} XOF</div>
                <div class="stat-label">Montant total payé</div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="filters-card">
        <form method="GET" action="{{ route('admin.factures.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Recherche</label>
                <input type="text" name="search" class="form-control" placeholder="Numéro, client..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-control">
                    <option value="">Tous</option>
                    <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="payee" {{ request('statut') == 'payee' ? 'selected' : '' }}>Payée</option>
                    <option value="annulee" {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                    <option value="rembourse" {{ request('statut') == 'rembourse' ? 'selected' : '' }}>Remboursée</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date début</label>
                <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date fin</label>
                <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Liste des factures --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des factures</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Objet</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($factures as $facture)
                            <tr>
                                <td>
                                    <strong style="color: #4e73df;">{{ $facture->numero_facture }}</strong>
                                </td>
                                <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                                <td>
                                    @if($facture->reservation->user)
                                        {{ $facture->reservation->user->nom }} {{ $facture->reservation->user->prenoms }}
                                    @else
                                        {{ $facture->reservation->nom }} {{ $facture->reservation->prenoms }}
                                    @endif
                                    <br>
                                    <small style="color: #858796;">{{ $facture->reservation->email }}</small>
                                </td>
                                <td>
                                    {{ $facture->reservation->objet->nom }}
                                    @if($facture->reservation->objet->categorie)
                                        <br><small style="color: #858796;">{{ $facture->reservation->objet->categorie->nom }}</small>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ number_format($facture->montant_total, 0) }} XOF</strong>
                                    @if($facture->montant_caution > 0)
                                        <br><small style="color: #858796;">+ Caution: {{ number_format($facture->montant_caution, 0) }} XOF</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-statut badge-{{ $facture->statut }}">
                                        @if($facture->statut == 'en_attente')
                                            <i class="fas fa-clock"></i> En attente
                                        @elseif($facture->statut == 'payee')
                                            <i class="fas fa-check"></i> Payée
                                        @elseif($facture->statut == 'annulee')
                                            <i class="fas fa-times"></i> Annulée
                                        @else
                                            <i class="fas fa-undo"></i> Remboursée
                                        @endif
                                    </span>
                                    @if($facture->date_paiement)
                                        <br><small style="color: #858796;">Payé le {{ $facture->date_paiement->format('d/m/Y') }}</small>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.factures.show', $facture) }}" class="btn btn-sm btn-info" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Aucune facture trouvée</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($factures->hasPages())
                <div style="margin-top: 1.5rem;">
                    {{ $factures->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>

@include('admin.layouts.footer')

