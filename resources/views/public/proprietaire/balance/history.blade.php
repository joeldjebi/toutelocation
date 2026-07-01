@extends('public.layouts.app')

@section('title', 'Historique des paiements')

@include('public.proprietaire.styles')
@push('styles')
<style>
    .history-page-title { font-size: 1.25rem; font-weight: 700; color: #111827; margin-bottom: 0; }
    .history-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.75rem; margin-bottom: 1.25rem; }
    .history-stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: box-shadow 0.2s, border-color 0.2s;
    }
    .history-stat-card:hover { border-color: #059669; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.12); }
    .history-stat-card .stat-num { font-size: 1.35rem; font-weight: 700; color: #111827; line-height: 1.2; }
    .history-stat-card .stat-num.text-success { color: #059669; }
    .history-stat-card .stat-num.text-warning { color: #d97706; }
    .history-stat-card .stat-num.text-danger { color: #dc2626; }
    .history-stat-card .stat-num.text-primary { color: #0284c7; font-size: 1.15rem; }
    .history-stat-card .stat-tag { font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem; }
    .history-recharge-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: linear-gradient(135deg, #059669, #047857); color: #fff; border-radius: 10px; font-weight: 600; font-size: 0.875rem; text-decoration: none; box-shadow: 0 2px 8px rgba(5, 150, 105, 0.3); transition: transform 0.2s, box-shadow 0.2s; }
    .history-recharge-btn:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(5, 150, 105, 0.4); }
    .proprio-section { background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); border: 1px solid #f0f0f0; overflow: hidden; }
    .proprio-section-header { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; background: #fafafa; }
    .proprio-section-header h2 { font-size: 0.95rem; font-weight: 600; color: #111827; margin: 0; }
    .history-filters .form-control, .history-filters .form-select { font-size: 0.85rem; border-radius: 8px; border-color: #e5e7eb; }
    .history-filters .form-control:focus, .history-filters .form-select:focus { border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15); }
    .history-table-wrap { overflow-x: auto; }
    .history-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
    .history-table th { padding: 0.75rem 1rem; text-align: left; font-weight: 600; color: #374151; background: #f9fafb; border-bottom: 1px solid #e5e7eb; }
    .history-table td { padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
    .history-table tbody tr { transition: background 0.15s; }
    .history-table tbody tr:hover { background: #f9fafb; }
    .history-table .tx-ref { font-family: monospace; font-size: 0.8rem; color: #6b7280; }
    .history-table .tx-amount { font-weight: 700; color: #111827; }
    .history-badge { display: inline-block; padding: 0.25rem 0.6rem; border-radius: 8px; font-size: 0.75rem; font-weight: 500; }
    .history-badge.completed { background: #d1fae5; color: #065f46; }
    .history-badge.pending { background: #fef3c7; color: #92400e; }
    .history-badge.failed { background: #fee2e2; color: #991b1b; }
    .history-badge.method { background: #e5e7eb; color: #374151; }
    .history-empty { text-align: center; padding: 2.5rem 1.5rem; color: #6b7280; }
    .history-empty-icon { font-size: 2.5rem; color: #d1d5db; margin-bottom: 0.75rem; }
    .history-pagination { padding: 1rem; border-top: 1px solid #f3f4f6; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h1 class="history-page-title"><i class="fas fa-history text-primary me-2"></i>Historique des paiements</h1>
                <a href="{{ route('public.user.proprietaire.balance.recharge') }}" class="history-recharge-btn"><i class="fas fa-plus"></i> Recharger</a>
            </div>

            @php $modeleEco = $admin->modele_economique ?? 'commission_prepayee'; @endphp
            @if($modeleEco === 'paiement_client')
            <div class="alert alert-info mb-3 py-2">
                <strong>Modèle Paiement client</strong> : Balance principale <strong>{{ number_format($admin->balance_paiement_client ?? 0, 0, ',', ' ') }} FCFA</strong> · Balance recharge {{ number_format($admin->balance ?? 0, 0, ',', ' ') }} FCFA
            </div>
            @endif

            <div class="history-stats">
                <div class="history-stat-card">
                    <div class="stat-num">{{ $stats['total'] }}</div>
                    <div class="stat-tag">Total</div>
                </div>
                <div class="history-stat-card">
                    <div class="stat-num text-success">{{ $stats['completed'] }}</div>
                    <div class="stat-tag">Réussies</div>
                </div>
                <div class="history-stat-card">
                    <div class="stat-num text-warning">{{ $stats['pending'] }}</div>
                    <div class="stat-tag">En attente</div>
                </div>
                <div class="history-stat-card">
                    <div class="stat-num text-danger">{{ $stats['failed'] }}</div>
                    <div class="stat-tag">Échouées</div>
                </div>
                <div class="history-stat-card">
                    <div class="stat-num text-primary">{{ number_format($stats['total_amount'], 0, ',', ' ') }} FCFA</div>
                    <div class="stat-tag">Montant total</div>
                </div>
            </div>

            <div class="proprio-section mb-3">
                <div class="proprio-section-header">
                    <h2><i class="fas fa-filter me-2 text-muted"></i>Filtres</h2>
                </div>
                <div class="p-3 history-filters">
                    <form method="GET" action="{{ route('public.user.proprietaire.balance.history') }}" class="row g-2">
                        <div class="col-md-2">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Statut</option>
                                <option value="pending" {{ ($filters['status'] ?? '') == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="completed" {{ ($filters['status'] ?? '') == 'completed' ? 'selected' : '' }}>Réussies</option>
                                <option value="failed" {{ ($filters['status'] ?? '') == 'failed' ? 'selected' : '' }}>Échouées</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $filters['date_from'] ?? '' }}" placeholder="Début">
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $filters['date_to'] ?? '' }}" placeholder="Fin">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success btn-sm w-100"><i class="fas fa-search me-1"></i>Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="proprio-section">
                <div class="proprio-section-header">
                    <h2 class="mb-0">Transactions</h2>
                </div>
                @if($transactions->count() > 0)
                    <div class="history-table-wrap">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Référence</th>
                                    <th>Montant</th>
                                    <th>Méthode</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $t)
                                    <tr>
                                        <td><small>{{ $t->created_at->format('d/m/Y H:i') }}</small></td>
                                        <td><span class="tx-ref">{{ \Illuminate\Support\Str::limit($t->reference, 12) }}</span></td>
                                        <td><span class="tx-amount">{{ number_format($t->amount, 0, ',', ' ') }} FCFA</span></td>
                                        <td><span class="history-badge method">{{ $t->payment_method ?? '—' }}</span></td>
                                        <td>
                                            @if($t->status === 'completed')<span class="history-badge completed">Réussi</span>
                                            @elseif($t->status === 'pending')<span class="history-badge pending">En attente</span>
                                            @else<span class="history-badge failed">Échoué</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($transactions->hasPages())
                        <div class="history-pagination d-flex justify-content-center">
                            {{ $transactions->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @else
                    <div class="history-empty">
                        <div class="history-empty-icon"><i class="fas fa-receipt"></i></div>
                        <p class="mb-0">Aucune transaction pour le moment.</p>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection
