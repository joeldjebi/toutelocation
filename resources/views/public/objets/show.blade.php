@extends('public.layouts.app')

@section('title', $objet->nom)

@push('styles')
<style>
    .objet-detail {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .objet-detail-header {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }
    @media (max-width: 768px) {
        .objet-detail-header {
            grid-template-columns: 1fr;
        }
    }
    .objet-detail-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        background: #e2e8f0;
    }
    .objet-detail-info {
        padding: 2rem;
    }
    .objet-detail-categorie {
        color: #718096;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }
    .objet-detail-nom {
        font-size: 2rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1rem;
    }
    .objet-detail-prix {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1.5rem;
    }
    .objet-detail-prix-label {
        font-size: 1rem;
        font-weight: 400;
        color: #718096;
    }
    .objet-detail-description {
        color: #4a5568;
        line-height: 1.8;
        margin-bottom: 2rem;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .info-item {
        padding: 1rem;
        background: #f7fafc;
        border-radius: 8px;
    }
    .info-label {
        font-size: 0.875rem;
        color: #718096;
        margin-bottom: 0.25rem;
    }
    .info-value {
        font-weight: 600;
        color: #2d3748;
    }
    .conditions-section {
        background: #f7fafc;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
    }
    .conditions-section h3 {
        margin-bottom: 1.5rem;
        color: #2d3748;
    }
    .conditions-list {
        list-style: none;
    }
    .conditions-list li {
        padding: 1rem;
        background: white;
        border-radius: 8px;
        margin-bottom: 0.75rem;
        border-left: 4px solid #4a5568;
    }
    .conditions-list li strong {
        display: block;
        margin-bottom: 0.5rem;
    }
    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 0.5rem;
    }
    .badge-danger {
        background: #fed7d7;
        color: #c53030;
    }
    .badge-warning {
        background: #feebc8;
        color: #c05621;
    }
    .btn-reservation {
        width: 100%;
        padding: 1rem;
        font-size: 1.125rem;
    }
    .objets-similaires {
        margin-top: 3rem;
    }
    .objets-similaires h2 {
        margin-bottom: 2rem;
        color: #2d3748;
    }
    .objets-grid-small {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1.5rem;
    }
    .objet-card-small {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    .objet-card-small:hover {
        transform: translateY(-2px);
    }
    .objet-card-small img {
        width: 100%;
        height: 150px;
        object-fit: cover;
    }
    .objet-card-small-body {
        padding: 1rem;
    }
    .objet-card-small-nom {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #2d3748;
    }
    .objet-card-small-prix {
        color: #4a5568;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="container">
    <a href="{{ route('public.objets.index') }}" class="btn btn-secondary" style="margin-bottom: 2rem;">
        <i class="fas fa-arrow-left"></i> Retour au catalogue
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="objet-detail">
        <div class="objet-detail-header">
            <div>
                @if($objet->image)
                    <img src="{{ asset('storage/' . $objet->image) }}"
                         alt="{{ $objet->nom }}"
                         class="objet-detail-image">
                @else
                    <div class="objet-detail-image" style="display: flex; align-items: center; justify-content: center; color: #cbd5e0;">
                        <i class="fas fa-image fa-5x"></i>
                    </div>
                @endif
            </div>
            <div class="objet-detail-info">
                <div class="objet-detail-categorie">{{ $objet->categorie ? $objet->categorie->nom : 'Sans catégorie' }}</div>
                <h1 class="objet-detail-nom">{{ $objet->nom }}</h1>
                <div class="objet-detail-prix">
                    {{ number_format($objet->prix_location, 0) }} <span class="objet-detail-prix-label">XOF/jour</span>
                </div>

                @if($objet->description)
                    <div class="objet-detail-description">
                        {{ $objet->description }}
                    </div>
                @endif

                <div class="info-grid">
                    @if($objet->prix_caution)
                    <div class="info-item">
                        <div class="info-label">Caution</div>
                        <div class="info-value">{{ number_format($objet->prix_caution, 0) }} XOF</div>
                    </div>
                    @endif
                    <div class="info-item">
                        <div class="info-label">État</div>
                        <div class="info-value">
                            @php
                                $etats = [
                                    'neuf' => 'Neuf',
                                    'bon_etat' => 'Bon état',
                                    'usage' => 'Usage',
                                    'endommage' => 'Endommagé'
                                ];
                            @endphp
                            {{ $etats[$objet->etat] ?? $objet->etat }}
                        </div>
                    </div>
                    @if($objet->localisation)
                    <div class="info-item">
                        <div class="info-label">Localisation</div>
                        <div class="info-value">{{ $objet->localisation }}</div>
                    </div>
                    @endif
                    @if($nombreAvis > 0)
                    <div class="info-item">
                        <div class="info-label">Note moyenne</div>
                        <div class="info-value" style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #fbbf24; font-size: 1.25rem;">★</span>
                            <strong>{{ number_format($noteMoyenne, 1) }}/5</strong>
                            <span style="color: #718096; font-size: 0.875rem;">({{ $nombreAvis }} avis)</span>
                        </div>
                    </div>
                    @endif
                </div>

                <a href="{{ route('public.objets.reservation', $objet) }}" class="btn btn-primary btn-reservation">
                    <i class="fas fa-calendar-check"></i> Réserver cet objet
                </a>
            </div>
        </div>
    </div>

    @if($objet->conditions->count() > 0)
    <div class="conditions-section">
        <h3><i class="fas fa-clipboard-list"></i> Conditions et prérequis de location</h3>
        <ol class="conditions-list">
            @foreach($objet->conditions as $condition)
                <li>
                    <strong>
                        {{ $condition->titre }}
                        @if($condition->obligatoire)
                            <span class="badge badge-danger">Obligatoire</span>
                        @else
                            <span class="badge badge-warning">Optionnel</span>
                        @endif
                    </strong>
                    @if($condition->description)
                        <div style="color: #4a5568; margin-top: 0.5rem;">{{ $condition->description }}</div>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
    @endif

    {{-- Section des avis --}}
    <div class="conditions-section" style="margin-top: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="margin: 0; color: #2d3748;">
                <i class="fas fa-star"></i> Avis clients
                @if($nombreAvis > 0)
                    <span style="color: #718096; font-size: 1rem; font-weight: 400;">({{ $nombreAvis }} avis)</span>
                @endif
            </h3>
            @if($nombreAvis > 0)
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="color: #fbbf24; font-size: 1.5rem;">★</span>
                    <strong style="font-size: 1.25rem; color: #2d3748;">{{ number_format($noteMoyenne, 1) }}/5</strong>
                </div>
            @endif
        </div>

        @if($avis->count() > 0)
            <div style="display: grid; gap: 1.5rem;">
                @foreach($avis as $unAvis)
                    <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #667eea;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                                    <div style="display: flex; gap: 0.25rem;">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span style="color: {{ $i <= $unAvis->note ? '#fbbf24' : '#cbd5e0' }}; font-size: 1.125rem;">★</span>
                                        @endfor
                                    </div>
                                    <strong style="color: #2d3748;">{{ $unAvis->note }}/5</strong>
                                </div>
                                <div style="color: #718096; font-size: 0.875rem;">
                                    @if($unAvis->user)
                                        <strong>{{ $unAvis->user->nom }} {{ $unAvis->user->prenoms }}</strong>
                                    @else
                                        <strong>Client</strong>
                                    @endif
                                    • {{ $unAvis->created_at->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>
                        @if($unAvis->commentaire)
                            <p style="margin: 0; color: #4a5568; line-height: 1.6;">{{ $unAvis->commentaire }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            @if($avis->hasPages())
                <div style="margin-top: 1.5rem; text-align: center;">
                    {{ $avis->links('pagination::bootstrap-4') }}
                </div>
            @endif
        @else
            <div style="text-align: center; padding: 2rem; color: #718096;">
                <i class="fas fa-star fa-3x" style="margin-bottom: 1rem; opacity: 0.3;"></i>
                <p>Aucun avis pour le moment.</p>
                <p style="font-size: 0.875rem; margin-top: 0.5rem;">Soyez le premier à donner votre avis !</p>
            </div>
        @endif
    </div>

    @if($objetsSimilaires->count() > 0)
    <div class="objets-similaires">
        <h2>Objets similaires</h2>
        <div class="objets-grid-small">
            @foreach($objetsSimilaires as $objetSimilaire)
                <a href="{{ route('public.objets.show', $objetSimilaire) }}" style="text-decoration: none;">
                    <div class="objet-card-small">
                        @if($objetSimilaire->image)
                            <img src="{{ asset('storage/' . $objetSimilaire->image) }}" alt="{{ $objetSimilaire->nom }}">
                        @else
                            <div style="width: 100%; height: 150px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #cbd5e0;">
                                <i class="fas fa-image fa-2x"></i>
                            </div>
                        @endif
                        <div class="objet-card-small-body">
                            <div class="objet-card-small-nom">{{ $objetSimilaire->nom }}</div>
                            <div class="objet-card-small-prix">{{ number_format($objetSimilaire->prix_location, 0) }} XOF/jour</div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

