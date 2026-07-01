@extends('public.layouts.app')

@section('title', 'Litiges')

@include('public.proprietaire.styles')
@push('styles')
<style>
    .litiges-page-title { font-size: 1.25rem; font-weight: 700; color: #111827; margin-bottom: 0; }
    .litiges-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 0.75rem; margin-bottom: 1.25rem; }
    .litiges-stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: box-shadow 0.2s, border-color 0.2s;
    }
    .litiges-stat-card:hover { border-color: #059669; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.12); }
    .litiges-stat-card .stat-num { font-size: 1.5rem; font-weight: 700; color: #111827; line-height: 1.2; }
    .litiges-stat-card .stat-num.text-primary { color: #2563eb; }
    .litiges-stat-card .stat-num.text-warning { color: #d97706; }
    .litiges-stat-card .stat-num.text-success { color: #059669; }
    .litiges-stat-card .stat-tag { font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem; }
    .proprio-section { background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); border: 1px solid #f0f0f0; overflow: hidden; }
    .proprio-section-header { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; background: #fafafa; }
    .proprio-section-header h2 { font-size: 0.95rem; font-weight: 600; color: #111827; margin: 0; }
    .litiges-filters .form-control, .litiges-filters .form-select { font-size: 0.85rem; border-radius: 8px; border-color: #e5e7eb; }
    .litiges-filters .form-control:focus, .litiges-filters .form-select:focus { border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15); }
    .litiges-table-wrap { overflow-x: auto; }
    .litiges-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
    .litiges-table th { padding: 0.75rem 1rem; text-align: left; font-weight: 600; color: #374151; background: #f9fafb; border-bottom: 1px solid #e5e7eb; }
    .litiges-table td { padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
    .litiges-table tbody tr { transition: background 0.15s; }
    .litiges-table tbody tr:hover { background: #f9fafb; }
    .litiges-table .litige-id { font-weight: 600; color: #6b7280; }
    .litiges-table .litige-sujet { font-weight: 600; color: #111827; }
    .litiges-table .litige-sujet-meta { font-size: 0.8rem; color: #6b7280; }
    .litiges-badge { display: inline-block; padding: 0.25rem 0.6rem; border-radius: 8px; font-size: 0.75rem; font-weight: 500; }
    .litiges-badge.ouvert { background: #dbeafe; color: #1e40af; }
    .litiges-badge.en_cours { background: #fef3c7; color: #92400e; }
    .litiges-badge.resolu { background: #d1fae5; color: #065f46; }
    .litiges-badge.ferme { background: #e5e7eb; color: #374151; }
    .litiges-badge.urgente { background: #fee2e2; color: #991b1b; }
    .litiges-badge.haute { background: #ffedd5; color: #9a3412; }
    .litiges-badge.moyenne { background: #fef3c7; color: #92400e; }
    .litiges-badge.basse { background: #e5e7eb; color: #374151; }
    .litiges-actions .btn { padding: 0.35rem 0.6rem; font-size: 0.8rem; border-radius: 8px; }
    .litiges-empty { text-align: center; padding: 2.5rem 1.5rem; color: #6b7280; }
    .litiges-empty-icon { font-size: 2.5rem; color: #d1d5db; margin-bottom: 0.75rem; }
    .litiges-pagination { padding: 1rem; border-top: 1px solid #f3f4f6; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <h1 class="litiges-page-title mb-3"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Litiges</h1>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <div class="litiges-stats">
                <div class="litiges-stat-card">
                    <div class="stat-num">{{ $stats['total'] }}</div>
                    <div class="stat-tag">Total</div>
                </div>
                <div class="litiges-stat-card">
                    <div class="stat-num text-primary">{{ $stats['ouverts'] }}</div>
                    <div class="stat-tag">Ouverts</div>
                </div>
                <div class="litiges-stat-card">
                    <div class="stat-num text-warning">{{ $stats['en_cours'] }}</div>
                    <div class="stat-tag">En cours</div>
                </div>
                <div class="litiges-stat-card">
                    <div class="stat-num text-success">{{ $stats['resolus'] }}</div>
                    <div class="stat-tag">Résolus</div>
                </div>
            </div>

            <div class="proprio-section mb-3">
                <div class="proprio-section-header">
                    <h2><i class="fas fa-filter me-2 text-muted"></i>Filtres</h2>
                </div>
                <div class="p-3 litiges-filters">
                    <form method="GET" action="{{ route('public.user.proprietaire.litiges.index') }}" class="row g-2">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Sujet, description..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <select name="statut" class="form-select form-select-sm">
                                <option value="">Tous les statuts</option>
                                <option value="ouvert" {{ request('statut') == 'ouvert' ? 'selected' : '' }}>Ouvert</option>
                                <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="resolu" {{ request('statut') == 'resolu' ? 'selected' : '' }}>Résolu</option>
                                <option value="ferme" {{ request('statut') == 'ferme' ? 'selected' : '' }}>Fermé</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="priorite" class="form-select form-select-sm">
                                <option value="">Priorité</option>
                                <option value="basse" {{ request('priorite') == 'basse' ? 'selected' : '' }}>Basse</option>
                                <option value="moyenne" {{ request('priorite') == 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                                <option value="haute" {{ request('priorite') == 'haute' ? 'selected' : '' }}>Haute</option>
                                <option value="urgente" {{ request('priorite') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success btn-sm w-100"><i class="fas fa-search me-1"></i>Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="proprio-section">
                <div class="proprio-section-header">
                    <h2 class="mb-0">Liste des litiges</h2>
                </div>
                @if($litiges->count() > 0)
                    <div class="litiges-table-wrap">
                        <table class="litiges-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Sujet</th>
                                    <th>Client</th>
                                    <th>Objet</th>
                                    <th>Priorité</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $prioriteLabels = ['basse' => 'Basse', 'moyenne' => 'Moyenne', 'haute' => 'Haute', 'urgente' => 'Urgente'];
                                    $statutLabels = ['ouvert' => 'Ouvert', 'en_cours' => 'En cours', 'resolu' => 'Résolu', 'ferme' => 'Fermé'];
                                @endphp
                                @foreach($litiges as $litige)
                                    <tr>
                                        <td><span class="litige-id">#{{ $litige->id }}</span></td>
                                        <td>
                                            <span class="litige-sujet">{{ $litige->sujet }}</span>
                                            @if($litige->messages->count() > 0)
                                                <br><span class="litige-sujet-meta"><i class="fas fa-comments"></i> {{ $litige->messages->count() }} message(s)</span>
                                            @endif
                                        </td>
                                        <td>@if($litige->user){{ $litige->user->nom }} {{ $litige->user->prenoms }}@elseif($litige->reservation){{ $litige->reservation->nom }} {{ $litige->reservation->prenoms }}@else—@endif</td>
                                        <td>@if($litige->reservation && $litige->reservation->objet){{ $litige->reservation->objet->nom }}@else—@endif</td>
                                        <td><span class="litiges-badge {{ $litige->priorite }}">{{ $prioriteLabels[$litige->priorite] ?? $litige->priorite }}</span></td>
                                        <td><span class="litiges-badge {{ $litige->statut }}">{{ $statutLabels[$litige->statut] ?? $litige->statut }}</span></td>
                                        <td>{{ $litige->date_ouverture->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="litiges-actions">
                                                <a href="{{ route('public.user.proprietaire.litiges.show', $litige) }}" class="btn btn-outline-primary btn-sm" title="Voir"><i class="fas fa-eye"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($litiges->hasPages())
                        <div class="litiges-pagination d-flex justify-content-center">
                            {{ $litiges->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @else
                    <div class="litiges-empty">
                        <div class="litiges-empty-icon"><i class="fas fa-check-circle"></i></div>
                        <p class="mb-0">Aucun litige pour le moment.</p>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection
