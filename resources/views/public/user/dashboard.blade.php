@extends('public.layouts.app')

@section('title', 'Mon espace')

@push('styles')
<style>
    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .dashboard-header {
        background: #d71514;
        color: white;
        padding: 2rem;
        border-radius: 16px;
        margin-bottom: 2rem;
    }
    .dashboard-header h1 {
        margin: 0;
        font-size: 2rem;
    }
    .dashboard-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
    }
    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }
    .stat-icon.primary {
        background: #d71514;
    }
    .stat-icon.success {
        background: #48bb78;
    }
    .stat-icon.warning {
        background: #ed8936;
    }
    .stat-content h3 {
        margin: 0;
        font-size: 2rem;
        color: #2d3748;
    }
    .stat-content p {
        margin: 0.25rem 0 0 0;
        color: #718096;
        font-size: 0.875rem;
    }
    .reservations-card {
        background: white;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .reservation-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        transition: background 0.2s;
    }
    .reservation-item:hover {
        background: #f7fafc;
    }
    .reservation-item:last-child {
        border-bottom: none;
    }
    .reservation-info h4 {
        margin: 0 0 0.5rem 0;
        color: #2d3748;
    }
    .reservation-info p {
        margin: 0.25rem 0;
        color: #718096;
        font-size: 0.875rem;
    }
    .badge-statut {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .badge-en_attente {
        background: #fef3c7;
        color: #92400e;
    }
    .badge-confirmee {
        background: #d1fae5;
        color: #065f46;
    }
    .badge-annulee {
        background: #fee2e2;
        color: #991b1b;
    }
    .quick-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
    @media (max-width: 768px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }
        .reservation-item {
            flex-direction: column;
            align-items: start;
            gap: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1><i class="fas fa-user-circle"></i> Bienvenue, {{ auth()->user()->name }} !</h1>
            <p>Gérez vos réservations et votre profil</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ auth()->user()->reservations()->count() }}</h3>
                    <p>Total réservations</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ auth()->user()->reservations()->where('statut', 'confirmee')->count() }}</h3>
                    <p>Confirmées</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ auth()->user()->reservations()->where('statut', 'en_attente')->count() }}</h3>
                    <p>En attente</p>
                </div>
            </div>
        </div>

        <div class="reservations-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 style="margin: 0; color: #2d3748;">Mes dernières réservations</h2>
                <a href="{{ route('public.user.reservations') }}" class="btn btn-primary">
                    Voir toutes <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            @if($groupedReservations->count() > 0)
                @foreach($groupedReservations as $groupeId => $groupeReservations)
                    @php
                        $firstReservation = $groupeReservations->first();
                        $isMultiple = $groupeReservations->count() > 1;
                    @endphp
                    <div class="reservation-item" style="{{ $isMultiple ? 'border-left: 4px solid #667eea;' : '' }}">
                        <div class="reservation-info">
                            @if($isMultiple)
                                <h4>
                                    <i class="fas fa-layer-group" style="color: #667eea;"></i> 
                                    Réservation groupée ({{ $groupeReservations->count() }} objet(s))
                                </h4>
                                <p style="color: #718096; font-size: 0.875rem;">
                                    {{ $firstReservation->created_at->format('d/m/Y à H:i') }}
                                </p>
                                @foreach($groupeReservations as $reservation)
                                    <p style="margin-top: 0.5rem;">
                                        <i class="fas fa-box"></i> {{ $reservation->objet->nom }}
                                        <span class="badge-statut badge-{{ $reservation->statut }}" style="margin-left: 0.5rem; font-size: 0.75rem;">
                                            @if($reservation->statut == 'en_attente')
                                                En attente
                                            @elseif($reservation->statut == 'confirmee')
                                                Confirmée
                                            @else
                                                Annulée
                                            @endif
                                        </span>
                                    </p>
                                @endforeach
                            @else
                                <h4>{{ $firstReservation->objet->nom }}</h4>
                                <p>
                                    <i class="fas fa-calendar"></i> 
                                    {{ $firstReservation->date_debut->format('d/m/Y') }} - {{ $firstReservation->date_fin->format('d/m/Y') }}
                                    ({{ $firstReservation->date_debut->diffInDays($firstReservation->date_fin) + 1 }} jour(s))
                                </p>
                                <p>
                                    <i class="fas fa-tag"></i> {{ $firstReservation->objet->categorie->nom }}
                                </p>
                            @endif
                        </div>
                        <div style="text-align: right;">
                            @if($isMultiple)
                                @php
                                    $totalGroupe = 0;
                                    foreach ($groupeReservations as $res) {
                                        $jours = $res->date_debut->diffInDays($res->date_fin) + 1;
                                        $totalGroupe += $res->objet->prix_location * $jours;
                                    }
                                @endphp
                                <p style="margin: 0; color: #2d3748; font-weight: 600; font-size: 1.125rem;">
                                    {{ number_format($totalGroupe, 0) }} XOF
                                </p>
                            @else
                                <span class="badge-statut badge-{{ $firstReservation->statut }}">
                                    @if($firstReservation->statut == 'en_attente')
                                        En attente
                                    @elseif($firstReservation->statut == 'confirmee')
                                        Confirmée
                                    @else
                                        Annulée
                                    @endif
                                </span>
                                <p style="margin: 0.5rem 0 0 0; color: #2d3748; font-weight: 600;">
                                    {{ number_format($firstReservation->objet->prix_location * ($firstReservation->date_debut->diffInDays($firstReservation->date_fin) + 1), 0) }} XOF
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div style="text-align: center; padding: 3rem; color: #718096;">
                    <i class="fas fa-calendar-times fa-3x" style="margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p>Vous n'avez pas encore de réservations.</p>
                    <a href="{{ route('public.objets.index') }}" class="btn btn-primary">
                        <i class="fas fa-search"></i> Parcourir le catalogue
                    </a>
                </div>
            @endif
        </div>

        <div class="quick-actions">
            <a href="{{ route('public.user.profile') }}" class="btn btn-secondary" style="flex: 1;">
                <i class="fas fa-user"></i> Mon profil
            </a>
            <a href="{{ route('public.user.reservations') }}" class="btn btn-secondary" style="flex: 1;">
                <i class="fas fa-list"></i> Toutes mes réservations
            </a>
            <a href="{{ route('public.litiges.index') }}" class="btn btn-secondary" style="flex: 1;">
                <i class="fas fa-exclamation-triangle"></i> Mes litiges
            </a>
        </div>
    </div>
</div>
@endsection

