@include('admin.layouts.header')

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800" style="font-weight: 700;">
                <i class="fas fa-history fa-fw text-primary"></i> Historique des paiements
            </h1>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Consultez l'historique de tous vos rechargements</p>
        </div>
        <div class="d-flex align-items-center gap-3 mt-3 mt-sm-0">
            <a href="{{ route('admin.balance.recharge') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle fa-sm"></i> Nouveau rechargement
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">
                <i class="fas fa-arrow-left fa-sm"></i> Retour
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow-sm h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total transactions
                            </div>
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
            <div class="card border-left-success shadow-sm h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Réussies
                            </div>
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
            <div class="card border-left-warning shadow-sm h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                En attente
                            </div>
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
            <div class="card border-left-info shadow-sm h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Montant total
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_amount'], 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-coins fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card shadow-sm mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-filter fa-fw"></i> Filtres
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.balance.history') }}" class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label small font-weight-bold">Statut</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="">Tous les statuts</option>
                        <option value="pending" {{ $filters['status'] == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="completed" {{ $filters['status'] == 'completed' ? 'selected' : '' }}>Réussies</option>
                        <option value="failed" {{ $filters['status'] == 'failed' ? 'selected' : '' }}>Échouées</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small font-weight-bold">Méthode de paiement</label>
                    <select name="payment_method" class="form-control form-control-sm">
                        <option value="">Toutes les méthodes</option>
                        <option value="wave" {{ $filters['payment_method'] == 'wave' ? 'selected' : '' }}>Wave</option>
                        <option value="orange" {{ $filters['payment_method'] == 'orange' ? 'selected' : '' }}>Orange Money</option>
                        <option value="mtn" {{ $filters['payment_method'] == 'mtn' ? 'selected' : '' }}>MTN Mobile Money</option>
                        <option value="moov" {{ $filters['payment_method'] == 'moov' ? 'selected' : '' }}>Moov Money</option>
                        <option value="djamo" {{ $filters['payment_method'] == 'djamo' ? 'selected' : '' }}>DJAMO</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small font-weight-bold">Date début</label>
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $filters['date_from'] }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small font-weight-bold">Date fin</label>
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $filters['date_to'] }}">
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                    <a href="{{ route('admin.balance.history') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-times"></i> Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des transactions -->
    <div class="card shadow-sm">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-list fa-fw"></i> Transactions ({{ $transactions->total() }})
            </h6>
        </div>
        <div class="card-body p-0">
            @if($transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Date</th>
                                <th>Référence</th>
                                <th>Montant</th>
                                <th>Méthode</th>
                                <th>Statut</th>
                                <th>Numéro mobile</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td>
                                        <div class="small text-gray-900">{{ $transaction->created_at->format('d/m/Y') }}</div>
                                        <div class="small text-muted">{{ $transaction->created_at->format('H:i') }}</div>
                                    </td>
                                    <td>
                                        <code class="small">{{ substr($transaction->reference, 0, 8) }}...</code>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-gray-900">
                                            {{ number_format($transaction->amount, 0, ',', ' ') }} FCFA
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $methods = [
                                                'wave' => ['name' => 'Wave', 'icon' => 'fa-mobile-alt', 'color' => 'primary'],
                                                'orange' => ['name' => 'Orange Money', 'icon' => 'fa-mobile-alt', 'color' => 'warning'],
                                                'mtn' => ['name' => 'MTN', 'icon' => 'fa-mobile-alt', 'color' => 'warning'],
                                                'moov' => ['name' => 'Moov', 'icon' => 'fa-mobile-alt', 'color' => 'info'],
                                                'djamo' => ['name' => 'DJAMO', 'icon' => 'fa-credit-card', 'color' => 'dark'],
                                            ];
                                            $method = $methods[$transaction->payment_method] ?? ['name' => $transaction->payment_method, 'icon' => 'fa-credit-card', 'color' => 'secondary'];
                                        @endphp
                                        <span class="badge badge-{{ $method['color'] }}">
                                            <i class="fas {{ $method['icon'] }}"></i> {{ $method['name'] }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($transaction->status === 'completed')
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle"></i> Réussi
                                            </span>
                                        @elseif($transaction->status === 'pending')
                                            <span class="badge badge-warning">
                                                <i class="fas fa-clock"></i> En attente
                                            </span>
                                        @elseif($transaction->status === 'failed')
                                            <span class="badge badge-danger">
                                                <i class="fas fa-times-circle"></i> Échoué
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">{{ $transaction->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ $transaction->numero_mobile ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-primary" 
                                                data-toggle="modal" 
                                                data-target="#transactionModal{{ $transaction->id }}">
                                            <i class="fas fa-eye"></i> Détails
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal Détails Transaction -->
                                <div class="modal fade" id="transactionModal{{ $transaction->id }}" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-receipt"></i> Détails de la transaction
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <strong>Référence :</strong><br>
                                                        <code>{{ $transaction->reference }}</code>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>ID Jeko :</strong><br>
                                                        <code class="small">{{ $transaction->jeko_payment_id ?? 'N/A' }}</code>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <strong>Montant :</strong><br>
                                                        <span class="h5 text-primary">
                                                            {{ number_format($transaction->amount, 0, ',', ' ') }} FCFA
                                                        </span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <strong>Méthode :</strong><br>
                                                        <span class="badge badge-{{ $method['color'] }}">
                                                            {{ $method['name'] }}
                                                        </span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <strong>Statut :</strong><br>
                                                        @if($transaction->status === 'completed')
                                                            <span class="badge badge-success">Réussi</span>
                                                        @elseif($transaction->status === 'pending')
                                                            <span class="badge badge-warning">En attente</span>
                                                        @elseif($transaction->status === 'failed')
                                                            <span class="badge badge-danger">Échoué</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <strong>Date de création :</strong><br>
                                                        {{ $transaction->created_at->format('d/m/Y à H:i:s') }}
                                                    </div>
                                                    @if($transaction->completed_at)
                                                        <div class="col-md-6">
                                                            <strong>Date de complétion :</strong><br>
                                                            {{ $transaction->completed_at->format('d/m/Y à H:i:s') }}
                                                        </div>
                                                    @endif
                                                </div>
                                                @if($transaction->numero_mobile)
                                                    <div class="mb-3">
                                                        <strong>Numéro mobile :</strong><br>
                                                        {{ $transaction->numero_mobile }}
                                                    </div>
                                                @endif
                                                @if($transaction->error_reason)
                                                    <div class="alert alert-danger">
                                                        <strong>Raison de l'erreur :</strong><br>
                                                        {{ $transaction->error_reason }}
                                                    </div>
                                                @endif
                                                @if($transaction->jeko_response)
                                                    <div class="mt-3">
                                                        <strong>Réponse Jeko :</strong>
                                                        <pre class="bg-light p-3 rounded small" style="max-height: 200px; overflow-y: auto;"><code>{{ json_encode($transaction->jeko_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer">
                    {{ $transactions->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-gray-300 mb-3"></i>
                    <p class="text-muted">Aucune transaction trouvée</p>
                    <a href="{{ route('admin.balance.recharge') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Effectuer un rechargement
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .border-left-primary {
        border-left: 4px solid #667eea !important;
    }

    .border-left-success {
        border-left: 4px solid #48bb78 !important;
    }

    .border-left-warning {
        border-left: 4px solid #ed8936 !important;
    }

    .border-left-info {
        border-left: 4px solid #4299e1 !important;
    }

    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #4a5568;
        border-top: none;
    }

    .table td {
        vertical-align: middle;
    }

    .table-hover tbody tr:hover {
        background-color: #f7fafc;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px 12px 0 0 !important;
    }

    .badge {
        padding: 0.5em 0.75em;
        font-weight: 500;
    }
</style>

@include('admin.layouts.footer')
