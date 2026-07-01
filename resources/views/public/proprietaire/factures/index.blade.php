@extends('public.layouts.app')

@section('title', 'Factures')

@include('public.proprietaire.styles')
@push('styles')
<style>
    .factures-page-title { font-size: 1.25rem; font-weight: 700; color: #111827; margin-bottom: 0; }
    .factures-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 0.75rem; margin-bottom: 1.25rem; }
    .factures-stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: box-shadow 0.2s, border-color 0.2s;
    }
    .factures-stat-card:hover { border-color: #059669; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.12); }
    .factures-stat-card .stat-num { font-size: 1.5rem; font-weight: 700; color: #111827; line-height: 1.2; }
    .factures-stat-card .stat-num.text-success { color: #059669; }
    .factures-stat-card .stat-num.text-warning { color: #d97706; }
    .factures-stat-card .stat-num.text-primary { color: #0284c7; font-size: 1.25rem; }
    .factures-stat-card .stat-tag { font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem; }
    .proprio-section { background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); border: 1px solid #f0f0f0; overflow: hidden; }
    .proprio-section-header { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; background: #fafafa; }
    .proprio-section-header h2 { font-size: 0.95rem; font-weight: 600; color: #111827; margin: 0; }
    .factures-filters .form-control, .factures-filters .form-select { font-size: 0.85rem; border-radius: 8px; border-color: #e5e7eb; }
    .factures-filters .form-control:focus, .factures-filters .form-select:focus { border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15); }
    .factures-table-wrap { overflow-x: auto; }
    .factures-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
    .factures-table th { padding: 0.75rem 1rem; text-align: left; font-weight: 600; color: #374151; background: #f9fafb; border-bottom: 1px solid #e5e7eb; }
    .factures-table td { padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
    .factures-table tbody tr { transition: background 0.15s; }
    .factures-table tbody tr:hover { background: #f9fafb; }
    .factures-table .facture-num { font-weight: 600; color: #059669; }
    .factures-table .facture-montant { font-weight: 700; color: #111827; }
    .factures-table .client-name { font-weight: 500; color: #111827; }
    .factures-table .client-email { font-size: 0.8rem; color: #6b7280; }
    .factures-badge { display: inline-block; padding: 0.25rem 0.6rem; border-radius: 8px; font-size: 0.75rem; font-weight: 500; }
    .factures-badge.en_attente { background: #fef3c7; color: #92400e; }
    .factures-badge.payee { background: #d1fae5; color: #065f46; }
    .factures-badge.annulee { background: #fee2e2; color: #991b1b; }
    .factures-badge.rembourse { background: #e5e7eb; color: #374151; }
    .factures-actions .btn { padding: 0.35rem 0.6rem; font-size: 0.8rem; border-radius: 8px; }
    .factures-empty { text-align: center; padding: 2.5rem 1.5rem; color: #6b7280; }
    .factures-empty-icon { font-size: 2.5rem; color: #d1d5db; margin-bottom: 0.75rem; }
    .factures-pagination { padding: 1rem; border-top: 1px solid #f3f4f6; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <h1 class="factures-page-title mb-3"><i class="fas fa-file-invoice text-success me-2"></i>Factures</h1>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <div class="factures-stats">
                <div class="factures-stat-card">
                    <div class="stat-num">{{ $stats['total'] }}</div>
                    <div class="stat-tag">Total factures</div>
                </div>
                <div class="factures-stat-card">
                    <div class="stat-num text-success">{{ $stats['payees'] }}</div>
                    <div class="stat-tag">Payées</div>
                </div>
                <div class="factures-stat-card">
                    <div class="stat-num text-warning">{{ $stats['en_attente'] }}</div>
                    <div class="stat-tag">En attente</div>
                </div>
                <div class="factures-stat-card">
                    <div class="stat-num text-primary">{{ number_format($stats['montant_total'], 0, ',', ' ') }} FCFA</div>
                    <div class="stat-tag">Montant encaissé</div>
                </div>
            </div>

            <div class="proprio-section mb-3">
                <div class="proprio-section-header">
                    <h2><i class="fas fa-filter me-2 text-muted"></i>Filtres</h2>
                </div>
                <div class="p-3 factures-filters">
                    <form method="GET" action="{{ route('public.user.proprietaire.factures.index') }}" class="row g-2">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Numéro, client..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <select name="statut" class="form-select form-select-sm">
                                <option value="">Tous les statuts</option>
                                <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="payee" {{ request('statut') == 'payee' ? 'selected' : '' }}>Payée</option>
                                <option value="annulee" {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                                <option value="rembourse" {{ request('statut') == 'rembourse' ? 'selected' : '' }}>Remboursée</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="date_debut" class="form-control form-control-sm" value="{{ request('date_debut') }}" placeholder="Début">
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="date_fin" class="form-control form-control-sm" value="{{ request('date_fin') }}" placeholder="Fin">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success btn-sm w-100"><i class="fas fa-search me-1"></i>Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="proprio-section">
                <div class="proprio-section-header">
                    <h2 class="mb-0">Liste des factures</h2>
                </div>
                @if($factures->count() > 0)
                    <div class="factures-table-wrap">
                        <table class="factures-table">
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
                                @foreach($factures as $facture)
                                    <tr>
                                        <td><span class="facture-num">{{ $facture->numero_facture }}</span></td>
                                        <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="client-name">@if($facture->reservation->user){{ $facture->reservation->user->nom }} {{ $facture->reservation->user->prenoms }}@else{{ $facture->reservation->nom }} {{ $facture->reservation->prenoms }}@endif</span>
                                            <br><span class="client-email">{{ $facture->reservation->email }}</span>
                                        </td>
                                        <td>{{ $facture->reservation->objet->nom }}</td>
                                        <td><span class="facture-montant">{{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA</span></td>
                                        <td>
                                            @php
                                                $statutLabels = ['en_attente' => 'En attente', 'payee' => 'Payée', 'annulee' => 'Annulée', 'rembourse' => 'Remboursée'];
                                            @endphp
                                            <span class="factures-badge {{ $facture->statut }}">{{ $statutLabels[$facture->statut] ?? $facture->statut }}</span>
                                        </td>
                                        <td>
                                            <div class="factures-actions d-flex gap-1">
                                                <a href="{{ route('public.user.proprietaire.factures.show', $facture) }}" class="btn btn-outline-primary btn-sm" title="Voir"><i class="fas fa-eye"></i></a>
                                                <a href="{{ route('public.user.proprietaire.factures.download', $facture) }}" class="btn btn-outline-secondary btn-sm" target="_blank" title="Télécharger"><i class="fas fa-download"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($factures->hasPages())
                        <div class="factures-pagination d-flex justify-content-center">
                            {{ $factures->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @else
                    <div class="factures-empty">
                        <div class="factures-empty-icon"><i class="fas fa-file-invoice"></i></div>
                        <p class="mb-0">Aucune facture pour le moment.</p>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection
