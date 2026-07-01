@extends('public.layouts.app')

@section('title', 'Espace propriétaire')

@include('public.proprietaire.styles')
@push('styles')
<style>
    .proprio-dash {
        max-width: 1100px;
        margin: 0 auto;
    }

    /* Hero header */
    .proprio-hero {
        background: linear-gradient(135deg, #059669 0%, #047857 50%, #065f46 100%);
        color: #fff;
        padding: 1rem 1.25rem;
        border-radius: 12px;
        margin-bottom: 1.25rem;
        position: relative;
        overflow: hidden;
    }
    .proprio-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 60%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        pointer-events: none;
    }
    .proprio-hero h1 {
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0 0 0.2rem 0;
        letter-spacing: -0.02em;
    }
    .proprio-hero p {
        margin: 0;
        opacity: 0.9;
        font-size: 0.8rem;
    }
    .proprio-hero-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        margin-bottom: 0.6rem;
    }

    /* Stat cards */
    .proprio-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    .proprio-stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.06);
        border: 1px solid #f0f0f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        overflow: hidden;
    }
    .proprio-stat-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 16px -4px rgba(0,0,0,0.1);
    }
    .proprio-stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 3px;
        height: 100%;
        border-radius: 3px 0 0 3px;
    }
    .proprio-stat-card.stat-objets::before { background: linear-gradient(180deg, #059669, #10b981); }
    .proprio-stat-card.stat-resa::before { background: linear-gradient(180deg, #0ea5e9, #38bdf8); }
    .proprio-stat-card .stat-icon-wrap {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }
    .proprio-stat-card.stat-objets .stat-icon-wrap { background: #d1fae5; color: #059669; }
    .proprio-stat-card.stat-resa .stat-icon-wrap { background: #e0f2fe; color: #0284c7; }
    .proprio-stat-card .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.2;
        margin-bottom: 0.15rem;
    }
    .proprio-stat-card .stat-label {
        font-size: 0.75rem;
        color: #6b7280;
        margin-bottom: 0.4rem;
    }
    .proprio-stat-card .stat-meta {
        font-size: 0.7rem;
        color: #9ca3af;
    }
    .proprio-stat-card .stat-cta {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        margin-top: 0.5rem;
        padding: 0.35rem 0.6rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }
    .proprio-stat-card.stat-objets .stat-cta { background: #ecfdf5; color: #059669; }
    .proprio-stat-card.stat-objets .stat-cta:hover { background: #d1fae5; }
    .proprio-stat-card.stat-resa .stat-cta { background: #eff6ff; color: #0284c7; }
    .proprio-stat-card.stat-resa .stat-cta:hover { background: #dbeafe; }

    /* Quick actions */
    .proprio-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 0.6rem;
        margin-bottom: 1.25rem;
    }
    .proprio-action-btn {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        text-decoration: none;
        color: #374151;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.2s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
    }
    .proprio-action-btn:hover {
        border-color: #059669;
        background: #f0fdf4;
        color: #047857;
        transform: translateY(-1px);
    }
    .proprio-action-btn i {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: linear-gradient(135deg, #059669, #047857);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }

    /* Section récentes */
    .proprio-section {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.06);
        border: 1px solid #f0f0f0;
        overflow: hidden;
    }
    .proprio-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #f3f4f6;
        background: #fafafa;
    }
    .proprio-section-header h2 {
        font-size: 0.95rem;
        font-weight: 600;
        color: #111827;
        margin: 0;
    }
    .proprio-section-header a {
        font-size: 0.8rem;
        font-weight: 500;
        color: #059669;
        text-decoration: none;
    }
    .proprio-section-header a:hover { text-decoration: underline; }
    .proprio-section-body { padding: 0; }

    .proprio-resa-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.7rem 1rem;
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.15s;
    }
    .proprio-resa-item:last-child { border-bottom: none; }
    .proprio-resa-item:hover { background: #f9fafb; }
    .proprio-resa-item .resa-object {
        font-weight: 600;
        font-size: 0.9rem;
        color: #111827;
        margin-bottom: 0.15rem;
    }
    .proprio-resa-item .resa-meta {
        font-size: 0.75rem;
        color: #6b7280;
    }
    .proprio-resa-badge {
        display: inline-block;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 500;
    }
    .proprio-resa-badge.confirmee { background: #d1fae5; color: #065f46; }
    .proprio-resa-badge.en_attente { background: #fef3c7; color: #92400e; }
    .proprio-resa-badge.annulee { background: #f3f4f6; color: #6b7280; }

    .proprio-empty {
        text-align: center;
        padding: 1.5rem 1rem;
        color: #9ca3af;
        font-size: 0.85rem;
    }
    .proprio-empty i {
        font-size: 1.75rem;
        opacity: 0.5;
        margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
        .proprio-hero { padding: 0.9rem 1rem; }
        .proprio-hero h1 { font-size: 1.1rem; }
        .proprio-stat-card .stat-value { font-size: 1.35rem; }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
    <div class="proprio-dash">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        <div class="proprio-hero">
            <div class="proprio-hero-icon"><i class="fas fa-store"></i></div>
            <h1>Espace propriétaire</h1>
            <p>Gérez vos objets en location et répondez aux demandes de vos clients</p>
        </div>

        <div class="proprio-stats">
            <div class="proprio-stat-card stat-objets">
                <div class="stat-icon-wrap"><i class="fas fa-box-open"></i></div>
                <div class="stat-value">{{ $statsObjets['total'] }}</div>
                <div class="stat-label">Objets au catalogue</div>
                <div class="stat-meta">{{ $statsObjets['disponibles'] }} disponibles</div>
                <a href="{{ route('public.user.proprietaire.objets.create') }}" class="stat-cta">
                    <i class="fas fa-plus"></i> Ajouter un objet ou un service
                </a>
            </div>
            <div class="proprio-stat-card stat-resa">
                <div class="stat-icon-wrap"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-value">{{ $statsReservations['total'] }}</div>
                <div class="stat-label">Réservations</div>
                <div class="stat-meta">{{ $statsReservations['en_attente'] }} en attente · {{ $statsReservations['confirmees'] }} confirmées</div>
                <a href="{{ route('public.user.proprietaire.reservations.index') }}" class="stat-cta">
                    <i class="fas fa-list"></i> Voir les demandes
                </a>
            </div>
        </div>

        <div class="proprio-actions">
            <a href="{{ route('public.user.proprietaire.objets.create') }}" class="proprio-action-btn">
                <i class="fas fa-plus"></i>
                <span>Ajouter un objet ou un service</span>
            </a>
            <a href="{{ route('public.user.proprietaire.reservations.index') }}" class="proprio-action-btn">
                <i class="fas fa-calendar-alt"></i>
                <span>Demandes de location</span>
            </a>
            <a href="{{ route('public.user.proprietaire.objets.index') }}" class="proprio-action-btn">
                <i class="fas fa-box-open"></i>
                <span>Voir mon catalogue</span>
            </a>
        </div>

        <div class="proprio-section">
            <div class="proprio-section-header">
                <h2><i class="fas fa-clock me-2"></i>Réservations récentes</h2>
                <a href="{{ route('public.user.proprietaire.reservations.index') }}">Voir tout <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="proprio-section-body">
                @if($reservationsRecentes->count() > 0)
                    @foreach($reservationsRecentes->take(5) as $reservation)
                        <div class="proprio-resa-item">
                            <div>
                                <div class="resa-object">{{ $reservation->objet->nom }}</div>
                                <div class="resa-meta">
                                    {{ $reservation->nom }} {{ $reservation->prenoms }}
                                    · {{ $reservation->date_debut->format('d/m/Y') }} → {{ $reservation->date_fin->format('d/m/Y') }}
                                </div>
                            </div>
                            <span class="proprio-resa-badge {{ $reservation->statut }}">
                                @if($reservation->statut === 'confirmee') Confirmée
                                @elseif($reservation->statut === 'en_attente') En attente
                                @else Annulée
                                @endif
                            </span>
                        </div>
                    @endforeach
                @else
                    <div class="proprio-empty">
                        <i class="fas fa-calendar-times"></i>
                        <p class="mb-0">Aucune réservation pour le moment.</p>
                        <a href="{{ route('public.user.proprietaire.objets.index') }}" class="btn btn-outline-success btn-sm mt-3">Publier des objets</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
        </main>
    </div>
</div>
@endsection
