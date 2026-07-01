@extends('public.layouts.app')

@section('title', 'Avis')

@include('public.proprietaire.styles')
@push('styles')
<style>
    .avis-page-title { font-size: 1.25rem; font-weight: 700; color: #111827; margin-bottom: 0; }
    .avis-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 0.75rem; margin-bottom: 1.25rem; }
    .avis-stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: box-shadow 0.2s, border-color 0.2s;
    }
    .avis-stat-card:hover { border-color: #059669; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.12); }
    .avis-stat-card .stat-num { font-size: 1.5rem; font-weight: 700; color: #111827; line-height: 1.2; }
    .avis-stat-card .stat-num.text-success { color: #059669; }
    .avis-stat-card .stat-num.text-warning { color: #d97706; }
    .avis-stat-card .stat-num.text-primary { color: #fbbf24; font-size: 1.35rem; }
    .avis-stat-card .stat-tag { font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem; }
    .proprio-section { background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); border: 1px solid #f0f0f0; overflow: hidden; }
    .proprio-section-header { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; background: #fafafa; }
    .proprio-section-header h2 { font-size: 0.95rem; font-weight: 600; color: #111827; margin: 0; }
    .avis-filters .form-control, .avis-filters .form-select { font-size: 0.85rem; border-radius: 8px; border-color: #e5e7eb; }
    .avis-filters .form-control:focus, .avis-filters .form-select:focus { border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15); }
    .avis-list { padding: 1rem; }
    .avis-card {
        background: #fff;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-bottom: 0.75rem;
        border: 1px solid #e5e7eb;
        border-left: 4px solid #059669;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .avis-card:last-child { margin-bottom: 0; }
    .avis-card:hover { border-color: #059669; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.08); }
    .avis-card-title { font-size: 1rem; font-weight: 600; color: #111827; margin-bottom: 0.35rem; }
    .avis-card-title a { color: inherit; text-decoration: none; }
    .avis-card-title a:hover { color: #059669; }
    .avis-card-meta { font-size: 0.8rem; color: #6b7280; display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem 1rem; }
    .star-filled { color: #fbbf24; }
    .star-empty { color: #e5e7eb; }
    .avis-badge { display: inline-block; padding: 0.25rem 0.6rem; border-radius: 8px; font-size: 0.75rem; font-weight: 500; }
    .avis-badge.approuve { background: #d1fae5; color: #065f46; }
    .avis-badge.attente { background: #fef3c7; color: #92400e; }
    .avis-card-comment { font-size: 0.875rem; color: #4b5563; background: #f9fafb; padding: 0.75rem 1rem; border-radius: 8px; margin: 0.75rem 0; line-height: 1.5; }
    .avis-card-actions { display: flex; gap: 0.35rem; flex-wrap: wrap; padding-top: 0.75rem; border-top: 1px solid #f3f4f6; }
    .avis-card-actions .btn { padding: 0.35rem 0.6rem; font-size: 0.8rem; border-radius: 8px; }
    .avis-empty { text-align: center; padding: 2.5rem 1.5rem; color: #6b7280; }
    .avis-empty-icon { font-size: 2.5rem; color: #d1d5db; margin-bottom: 0.75rem; }
    .avis-pagination { padding: 1rem; border-top: 1px solid #f3f4f6; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <h1 class="avis-page-title mb-3"><i class="fas fa-star text-warning me-2"></i>Avis sur mes objets et services</h1>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <div class="avis-stats">
                <div class="avis-stat-card">
                    <div class="stat-num">{{ $stats['total'] }}</div>
                    <div class="stat-tag">Total avis</div>
                </div>
                <div class="avis-stat-card">
                    <div class="stat-num text-success">{{ $stats['approuves'] }}</div>
                    <div class="stat-tag">Approuvés</div>
                </div>
                <div class="avis-stat-card">
                    <div class="stat-num text-warning">{{ $stats['en_attente'] }}</div>
                    <div class="stat-tag">En attente</div>
                </div>
                <div class="avis-stat-card">
                    <div class="stat-num text-primary">{{ $stats['note_moyenne'] }}/5</div>
                    <div class="stat-tag">Note moyenne</div>
                </div>
            </div>

            <div class="proprio-section mb-3">
                <div class="proprio-section-header">
                    <h2><i class="fas fa-filter me-2 text-muted"></i>Filtres</h2>
                </div>
                <div class="p-3 avis-filters">
                    <form method="GET" action="{{ route('public.user.proprietaire.avis.index') }}" class="row g-2">
                        <div class="col-md-3">
                            <select name="objet_id" class="form-select form-select-sm">
                                <option value="">Tous les objets</option>
                                @foreach($objets as $objet)
                                    <option value="{{ $objet->id }}" {{ request('objet_id') == $objet->id ? 'selected' : '' }}>{{ $objet->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="note" class="form-select form-select-sm">
                                <option value="">Note</option>
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" {{ request('note') == (string)$i ? 'selected' : '' }}>{{ $i }} ★</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="approuve" class="form-select form-select-sm">
                                <option value="">Tous</option>
                                <option value="1" {{ request('approuve') == '1' ? 'selected' : '' }}>Approuvés</option>
                                <option value="0" {{ request('approuve') == '0' ? 'selected' : '' }}>En attente</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher dans les commentaires..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success btn-sm w-100"><i class="fas fa-search me-1"></i>Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="proprio-section">
                <div class="proprio-section-header">
                    <h2 class="mb-0">Liste des avis</h2>
                </div>
                @if($avis->count() > 0)
                    <div class="avis-list">
                        @foreach($avis as $unAvis)
                            <div class="avis-card">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <div>
                                        <h3 class="avis-card-title">
                                            <a href="{{ route('public.user.proprietaire.objets.show', $unAvis->objet) }}">{{ $unAvis->objet->nom }}</a>
                                        </h3>
                                        <div class="avis-card-meta">
                                            @for($i = 1; $i <= 5; $i++)<span class="{{ $i <= $unAvis->note ? 'star-filled' : 'star-empty' }}">★</span>@endfor
                                            <span>{{ $unAvis->note }}/5</span>
                                            @if($unAvis->user)
                                                <span><i class="fas fa-user me-1"></i>{{ $unAvis->user->nom }} {{ $unAvis->user->prenoms }}</span>
                                            @else
                                                <span>Anonyme</span>
                                            @endif
                                            <span><i class="fas fa-calendar me-1"></i>{{ $unAvis->created_at->format('d/m/Y') }}</span>
                                        </div>
                                    </div>
                                    <span class="avis-badge {{ $unAvis->approuve ? 'approuve' : 'attente' }}">{{ $unAvis->approuve ? 'Approuvé' : 'En attente' }}</span>
                                </div>
                                @if($unAvis->commentaire)
                                    <div class="avis-card-comment">{{ $unAvis->commentaire }}</div>
                                @endif
                                <div class="avis-card-actions">
                                    <form action="{{ route('public.user.proprietaire.avis.toggleApprouve', $unAvis) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $unAvis->approuve ? 'btn-outline-warning' : 'btn-success' }}">{{ $unAvis->approuve ? 'Désapprouver' : 'Approuver' }}</button>
                                    </form>
                                    <form action="{{ route('public.user.proprietaire.avis.destroy', $unAvis) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet avis ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                    <a href="{{ route('public.user.proprietaire.objets.show', $unAvis->objet) }}" class="btn btn-outline-primary btn-sm">Voir l'objet</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($avis->hasPages())
                        <div class="avis-pagination d-flex justify-content-center">
                            {{ $avis->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @else
                    <div class="avis-empty">
                        <div class="avis-empty-icon"><i class="fas fa-star"></i></div>
                        <p class="mb-0">Aucun avis pour vos objets.</p>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection
