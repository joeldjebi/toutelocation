@extends('public.layouts.app')

@section('title', 'Mes litiges')

@push('styles')
<style>
    .litiges-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .filters-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    .litiges-list {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .litige-card {
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        transition: background 0.2s;
    }
    .litige-card:hover {
        background: #f7fafc;
    }
    .litige-card:last-child {
        border-bottom: none;
    }
    .litige-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 1rem;
    }
    .litige-header h3 {
        margin: 0;
        color: #2d3748;
    }
    .badge-statut {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .badge-ouvert {
        background: #dbeafe;
        color: #1e40af;
    }
    .badge-en_cours {
        background: #fef3c7;
        color: #92400e;
    }
    .badge-resolu {
        background: #d1fae5;
        color: #065f46;
    }
    .badge-ferme {
        background: #e5e7eb;
        color: #374151;
    }
    .badge-priorite {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 0.5rem;
    }
    .badge-basse {
        background: #e5e7eb;
        color: #6b7280;
    }
    .badge-moyenne {
        background: #fef3c7;
        color: #92400e;
    }
    .badge-haute {
        background: #fed7aa;
        color: #c2410c;
    }
    .badge-urgente {
        background: #fee2e2;
        color: #991b1b;
    }
    .litige-info {
        color: #718096;
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }
    @media (max-width: 768px) {
        .litige-header {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="litiges-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="color: #2d3748;"><i class="fas fa-exclamation-triangle"></i> Mes litiges</h1>
            <a href="{{ route('public.litiges.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Créer un litige
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="filters-card">
            <form method="GET" action="{{ route('public.litiges.index') }}">
                <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 1rem; align-items: end;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Filtrer par statut</label>
                        <select name="statut" class="form-control" onchange="this.form.submit()">
                            <option value="">Tous les statuts</option>
                            <option value="ouvert" {{ request('statut') == 'ouvert' ? 'selected' : '' }}>Ouvert</option>
                            <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                            <option value="resolu" {{ request('statut') == 'resolu' ? 'selected' : '' }}>Résolu</option>
                            <option value="ferme" {{ request('statut') == 'ferme' ? 'selected' : '' }}>Fermé</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Filtrer par priorité</label>
                        <select name="priorite" class="form-control" onchange="this.form.submit()">
                            <option value="">Toutes les priorités</option>
                            <option value="basse" {{ request('priorite') == 'basse' ? 'selected' : '' }}>Basse</option>
                            <option value="moyenne" {{ request('priorite') == 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                            <option value="haute" {{ request('priorite') == 'haute' ? 'selected' : '' }}>Haute</option>
                            <option value="urgente" {{ request('priorite') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                        </select>
                    </div>
                    @if(request()->anyFilled(['statut', 'priorite']))
                        <a href="{{ route('public.litiges.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Réinitialiser
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="litiges-list">
            @if($litiges->count() > 0)
                @foreach($litiges as $litige)
                    <div class="litige-card">
                        <div class="litige-header">
                            <div>
                                <h3>{{ $litige->sujet }}</h3>
                                <div class="litige-info">
                                    <i class="fas fa-calendar"></i> Ouvert le {{ $litige->date_ouverture->format('d/m/Y à H:i') }}
                                    @if($litige->reservation)
                                        • Réservation #{{ $litige->reservation->id }}
                                        @if($litige->reservation->objet)
                                            • {{ $litige->reservation->objet->nom }}
                                        @endif
                                    @endif
                                </div>
                                @if($litige->messages->count() > 0)
                                    <div class="litige-info">
                                        <i class="fas fa-comments"></i> {{ $litige->messages->count() }} message(s)
                                    </div>
                                @endif
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 0.5rem; align-items: flex-end;">
                                <span class="badge-statut badge-{{ $litige->statut }}">
                                    @if($litige->statut == 'ouvert')
                                        <i class="fas fa-folder-open"></i> Ouvert
                                    @elseif($litige->statut == 'en_cours')
                                        <i class="fas fa-spinner"></i> En cours
                                    @elseif($litige->statut == 'resolu')
                                        <i class="fas fa-check-circle"></i> Résolu
                                    @else
                                        <i class="fas fa-lock"></i> Fermé
                                    @endif
                                </span>
                                <span class="badge-priorite badge-{{ $litige->priorite }}">
                                    @if($litige->priorite == 'urgente')
                                        <i class="fas fa-exclamation"></i> Urgente
                                    @elseif($litige->priorite == 'haute')
                                        <i class="fas fa-arrow-up"></i> Haute
                                    @elseif($litige->priorite == 'moyenne')
                                        <i class="fas fa-minus"></i> Moyenne
                                    @else
                                        <i class="fas fa-arrow-down"></i> Basse
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div style="margin-top: 1rem; padding: 1rem; background: #f7fafc; border-radius: 8px;">
                            <p style="margin: 0; color: #4a5568;">{{ Str::limit($litige->description, 200) }}</p>
                        </div>

                        <div style="margin-top: 1rem; display: flex; justify-content: space-between; align-items: center;">
                            <a href="{{ route('public.litiges.show', $litige) }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i> Voir les détails
                            </a>
                            @if($litige->statut != 'ferme')
                                <span style="color: #718096; font-size: 0.875rem;">
                                    <i class="fas fa-clock"></i> 
                                    @if($litige->statut == 'resolu')
                                        Résolu le {{ $litige->date_resolution->format('d/m/Y à H:i') }}
                                    @else
                                        En attente de réponse
                                    @endif
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div style="padding: 1.5rem; text-align: center;">
                    {{ $litiges->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            @else
                <div style="text-align: center; padding: 4rem 2rem; color: #718096;">
                    <i class="fas fa-check-circle fa-4x" style="margin-bottom: 1rem; opacity: 0.5; color: #48bb78;"></i>
                    <h3>Aucun litige</h3>
                    <p>Vous n'avez pas encore de litiges.</p>
                    <a href="{{ route('public.litiges.create') }}" class="btn btn-primary" style="margin-top: 1rem;">
                        <i class="fas fa-plus"></i> Créer un litige
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

