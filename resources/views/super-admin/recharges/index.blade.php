@include('super-admin.layouts.header')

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
        background-color: #2c3e50;
        border-color: #2c3e50;
        color: white;
        font-weight: 600;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-wallet"></i> {{ $pageTitle ?? 'Historique des paiements' }}</h1>
    <span class="badge badge-primary">{{ $transactions->total() }} transaction(s)</span>
</div>

{{-- Statistiques --}}
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total transactions</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Complétées</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">En attente</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Montant total</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_amount'], 0, ',', ' ') }} XOF</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des transactions</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ ($listType ?? 'recharges') === 'paiements_clients' ? route('super-admin.paiements-clients.index') : route('super-admin.recharges.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par référence, loueur, email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Complétée</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Échouée</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="payment_method" class="form-control">
                        <option value="">Toutes les méthodes</option>
                        <option value="wave" {{ request('payment_method') == 'wave' ? 'selected' : '' }}>Wave</option>
                        <option value="orange" {{ request('payment_method') == 'orange' ? 'selected' : '' }}>Orange</option>
                        <option value="mtn" {{ request('payment_method') == 'mtn' ? 'selected' : '' }}>MTN</option>
                        <option value="moov" {{ request('payment_method') == 'moov' ? 'selected' : '' }}>Moov</option>
                        <option value="djamo" {{ request('payment_method') == 'djamo' ? 'selected' : '' }}>Djamo</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="admin_id" class="form-control">
                        <option value="">Tous les loueurs</option>
                        @foreach($loueurs as $loueur)
                            <option value="{{ $loueur->id }}" {{ request('admin_id') == $loueur->id ? 'selected' : '' }}>
                                {{ $loueur->nom_structure }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="row">
                        <div class="col-6">
                            <input type="date" name="date_from" class="form-control" placeholder="Date début" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-6">
                            <input type="date" name="date_to" class="form-control" placeholder="Date fin" value="{{ request('date_to') }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                    <a href="{{ ($listType ?? 'recharges') === 'paiements_clients' ? route('super-admin.paiements-clients.index') : route('super-admin.recharges.index') }}" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Réinitialiser
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Référence</th>
                        @if(($listType ?? '') === 'paiements_clients')
                        <th>Réservation</th>
                        @endif
                        <th>Loueur</th>
                        <th>Montant</th>
                        <th>Méthode</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->id }}</td>
                        <td><code>{{ $transaction->reference }}</code></td>
                        @if(($listType ?? '') === 'paiements_clients')
                        <td>
                            @if($transaction->reservation)
                                #{{ $transaction->reservation->id }}
                                @if($transaction->reservation->objet)
                                    <br><small>{{ $transaction->reservation->objet->nom }}</small>
                                @endif
                            @else
                                —
                            @endif
                        </td>
                        @endif
                        <td>
                            <strong>{{ $transaction->admin->nom_structure }}</strong><br>
                            <small class="text-muted">{{ $transaction->admin->email }}</small>
                        </td>
                        <td><strong>{{ number_format($transaction->amount, 0, ',', ' ') }} XOF</strong></td>
                        <td>
                            @if($transaction->payment_method == 'wave')
                                <span class="badge badge-info">Wave</span>
                            @elseif($transaction->payment_method == 'mtn')
                                <span class="badge badge-primary">MTN</span>
                            @elseif($transaction->payment_method == 'moov')
                                <span class="badge badge-success">Moov</span>
                            @elseif($transaction->payment_method == 'djamo')
                                <span class="badge badge-warning">Djamo</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($transaction->payment_method) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($transaction->status == 'completed')
                                <span class="badge badge-success">Complétée</span>
                            @elseif($transaction->status == 'pending')
                                <span class="badge badge-warning">En attente</span>
                            @elseif($transaction->status == 'failed')
                                <span class="badge badge-danger">Échouée</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($transaction->status) }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $transaction->created_at->format('d/m/Y') }}<br>
                            <small class="text-muted">{{ $transaction->created_at->format('H:i') }}</small>
                        </td>
                        <td>
                            <a href="{{ route('super-admin.recharges.show', $transaction) }}" class="btn btn-sm btn-info" title="Voir la fiche (retour selon le type)">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                            @if($transaction->jeko_payment_id)
                            <form action="{{ route('super-admin.recharges.checkStatus', $transaction) }}" method="POST" class="d-inline" onsubmit="return confirm('Vérifier le statut auprès de Jeko ?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning" title="Vérifier le statut">
                                    <i class="fas fa-sync-alt"></i> Vérifier
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ ($listType ?? '') === 'paiements_clients' ? 9 : 8 }}" class="text-center">Aucune transaction trouvée</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Affichage de {{ $transactions->firstItem() }} à {{ $transactions->lastItem() }} sur {{ $transactions->total() }} transactions (10 par page)
            </div>
            <div>
                {{ $transactions->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
