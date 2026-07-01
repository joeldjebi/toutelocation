@extends('public.layouts.app')

@section('title', $objet->nom)

@push('styles')
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }
    .breadcrumb-nav {
        margin-bottom: 1.5rem;
        animation: fadeInUp 0.4s ease-out;
    }
    .breadcrumb-nav a {
        color: #718096;
        text-decoration: none;
        transition: color 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .breadcrumb-nav a:hover {
        color: #d71514;
    }
    .objet-detail {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-bottom: 2rem;
        animation: fadeInUp 0.6s ease-out;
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
    .objet-detail-image-wrapper {
        position: relative;
        overflow: hidden;
        border-radius: 16px 0 0 16px;
    }
    @media (max-width: 768px) {
        .objet-detail-image-wrapper {
            border-radius: 16px 16px 0 0;
        }
    }
    .objet-detail-image {
        width: 100%;
        object-fit: contain;
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
        transition: transform 0.4s ease;
    }
    .objet-detail-image:hover {
        transform: scale(1.05);
    }
    .objet-detail-info {
        padding: 2.5rem;
        display: flex;
        flex-direction: column;
        animation: slideInLeft 0.6s ease-out;
    }
    .objet-detail-categorie {
        color: #718096;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
    }
    .objet-detail-nom {
        font-size: 2.25rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 1.5rem;
        line-height: 1.3;
    }
    .objet-detail-prix {
        font-size: 2.75rem;
        font-weight: 700;
        background: linear-gradient(135deg, #d71514 0%, #b81211 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
    }
    .objet-detail-prix-label {
        font-size: 1.125rem;
        font-weight: 400;
        color: #718096;
        -webkit-text-fill-color: #718096;
    }
    .rating-badge-large {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        background: linear-gradient(135deg, rgba(254, 243, 199, 0.95) 0%, rgba(251, 191, 36, 0.95) 100%);
        border-radius: 12px;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.2);
    }
    .rating-badge-large .star {
        color: #f59e0b;
        font-size: 1.5rem;
        animation: pulse 2s ease-in-out infinite;
    }
    .rating-badge-large .score {
        font-size: 1.25rem;
        font-weight: 700;
        color: #92400e;
    }
    .rating-badge-large .count {
        font-size: 0.9375rem;
        color: #92400e;
    }
    .objet-detail-description {
        color: #4a5568;
        line-height: 1.8;
        margin-bottom: 2rem;
        font-size: 1.0625rem;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .info-item {
        padding: 1.25rem;
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .info-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #d71514;
    }
    .info-label {
        font-size: 0.8125rem;
        color: #718096;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
    }
    .info-value {
        font-weight: 600;
        color: #1a202c;
        font-size: 1.0625rem;
    }
    .conditions-section {
        background: linear-gradient(135deg, #f7fafc 0%, #ffffff 100%);
        padding: 2.5rem;
        border-radius: 16px;
        margin-bottom: 2rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }
    .conditions-section:nth-child(2) {
        animation-delay: 0.2s;
    }
    .conditions-section h3 {
        margin-bottom: 1.5rem;
        color: #1a202c;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .conditions-section h3 i {
        color: #d71514;
    }
    .conditions-list {
        list-style: none;
        padding: 0;
    }
    .conditions-list li {
        padding: 1.25rem;
        background: white;
        border-radius: 12px;
        margin-bottom: 1rem;
        border-left: 4px solid #d71514;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .conditions-list li:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(215, 21, 20, 0.15);
    }
    .conditions-list li strong {
        display: block;
        margin-bottom: 0.75rem;
        color: #1a202c;
        font-size: 1.0625rem;
    }
    .badge {
        display: inline-block;
        padding: 0.375rem 0.875rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 0.75rem;
        transition: all 0.3s ease;
    }
    .badge-danger {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
    }
    .badge-warning {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
        box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);
    }
    .btn-reservation {
        width: 100%;
        padding: 1.25rem;
        font-size: 1.125rem;
        font-weight: 600;
        background: linear-gradient(135deg, #d71514 0%, #b81211 100%);
        border: none;
        border-radius: 12px;
        color: white;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(215, 21, 20, 0.3);
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
    .btn-loueur-profile {
        width: 100%;
        padding: 1.25rem;
        font-size: 1.125rem;
        font-weight: 600;
        background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
        border: none;
        border-radius: 12px;
        color: white;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(74, 85, 104, 0.3);
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
    .btn-loueur-profile::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }
    .btn-loueur-profile:hover::before {
        left: 100%;
    }
    .btn-loueur-profile:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(74, 85, 104, 0.4);
    }
    .btn-reservation::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }
    .btn-reservation:hover::before {
        left: 100%;
    }
    .btn-reservation:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(215, 21, 20, 0.4);
    }
    .objets-similaires {
        margin-top: 3rem;
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
        animation-delay: 0.3s;
    }
    .objets-similaires h2 {
        margin-bottom: 2rem;
        color: #1a202c;
        font-size: 1.75rem;
    }
    .objets-grid-small {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 1.5rem;
    }
    .objet-card-small {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #f0f0f0;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .objet-card-small:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 8px 24px rgba(215, 21, 20, 0.2);
        border-color: #d71514;
    }
    .objet-card-small img {
        width: 100%;
        height: 180px;
        object-fit: contain;
        transition: transform 0.4s ease;
    }
    .objet-card-small:hover img {
        transform: scale(1.1);
    }
    .objet-card-small-body {
        padding: 1.25rem;
    }
    .objet-card-small-nom {
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #1a202c;
        font-size: 1.0625rem;
    }
    .objet-card-small-prix {
        color: #d71514;
        font-weight: 700;
        font-size: 1.125rem;
    }
    .avis-section {
        background: linear-gradient(135deg, #f7fafc 0%, #ffffff 100%);
        padding: 2.5rem;
        border-radius: 16px;
        margin-top: 2rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
        animation-delay: 0.4s;
    }
    .avis-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .avis-header h3 {
        margin: 0;
        color: #1a202c;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .avis-header h3 i {
        color: #d71514;
    }
    .avis-rating-summary {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        background: linear-gradient(135deg, rgba(254, 243, 199, 0.95) 0%, rgba(251, 191, 36, 0.95) 100%);
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.2);
    }
    .avis-rating-summary .star {
        color: #f59e0b;
        font-size: 1.75rem;
    }
    .avis-rating-summary .score {
        font-size: 1.5rem;
        font-weight: 700;
        color: #92400e;
    }
    .avis-item {
        background: white;
        padding: 1.75rem;
        border-radius: 12px;
        border-left: 4px solid #d71514;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
        animation: fadeInUp 0.5s ease-out;
        animation-fill-mode: both;
    }
    .avis-item:nth-child(1) { animation-delay: 0.1s; }
    .avis-item:nth-child(2) { animation-delay: 0.2s; }
    .avis-item:nth-child(3) { animation-delay: 0.3s; }
    .avis-item:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 16px rgba(215, 21, 20, 0.15);
    }
    .avis-header-item {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 1rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .avis-stars {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .avis-stars .stars {
        display: flex;
        gap: 0.25rem;
    }
    .avis-stars .star {
        color: #fbbf24;
        font-size: 1.125rem;
    }
    .avis-stars .star-empty {
        color: #cbd5e0;
    }
    .avis-stars .score {
        font-weight: 700;
        color: #1a202c;
        font-size: 1.125rem;
    }
    .avis-author {
        color: #718096;
        font-size: 0.9375rem;
    }
    .avis-author strong {
        color: #1a202c;
    }
    .avis-comment {
        margin: 0;
        color: #4a5568;
        line-height: 1.7;
        font-size: 1rem;
    }
    .empty-avis {
        text-align: center;
        padding: 3rem 2rem;
        color: #718096;
    }
    .empty-avis i {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        opacity: 0.3;
        color: #cbd5e0;
    }
    .empty-avis p {
        font-size: 1.125rem;
        margin-bottom: 0.5rem;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="breadcrumb-nav">
        <a href="{{ route('public.objets.index') }}">
            <i class="fas fa-arrow-left"></i> Retour au catalogue
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="animation: fadeInUp 0.4s ease-out;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" style="animation: fadeInUp 0.4s ease-out;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="objet-detail">
        <div class="objet-detail-header">
            <div class="objet-detail-image-wrapper">
                @php
                    // Déterminer quelle image utiliser
                    $imageToUse = $objet->image;
                    if (!$imageToUse && $objet->type === 'service' && $objet->categorie && $objet->categorie->image) {
                        $imageToUse = $objet->categorie->image;
                    }
                @endphp
                @if($imageToUse)
                    <img src="/{{ $imageToUse }}"
                         alt="{{ $objet->nom }}"
                         class="objet-detail-image">
                @else
                    <div class="objet-detail-image" style="display: flex; align-items: center; justify-content: center; color: #cbd5e0;">
                        <i class="fas fa-image fa-5x"></i>
                    </div>
                @endif
            </div>
            <div class="objet-detail-info">
                <div class="objet-detail-categorie">
                    <i class="fas fa-tag"></i> {{ $objet->categorie ? $objet->categorie->nom : 'Sans catégorie' }}
                </div>
                <h1 class="objet-detail-nom">{{ $objet->nom }}</h1>

                @if($nombreAvis > 0)
                    <div class="rating-badge-large">
                        <span class="star">★</span>
                        <span class="score">{{ number_format($noteMoyenne, 1) }}/5</span>
                        <span class="count">({{ $nombreAvis }} avis)</span>
                    </div>
                @endif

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
                        <div class="info-label"><i class="fas fa-shield-alt"></i> Caution</div>
                        <div class="info-value">{{ number_format($objet->prix_caution, 0) }} XOF</div>
                    </div>
                    @endif
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-check-circle"></i> État</div>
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
                        <div class="info-label"><i class="fas fa-map-marker-alt"></i> Localisation</div>
                        <div class="info-value">{{ $objet->localisation }}</div>
                    </div>
                    @endif
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-user-tie"></i> Propriétaire</div>
                        <div class="info-value">{{ $objet->admin->prenoms ?? '' }} {{ $objet->admin->nom ?? 'N/A' }}</div>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    @php $isOwner = Auth::guard('admin')->check() && $objet->admin_id == Auth::guard('admin')->id(); @endphp
                    @if(!$isOwner)
                    <a href="{{ route('public.objets.reservation', $objet) }}" class="btn-reservation" style="flex: 1; min-width: 200px;">
                        <i class="fas fa-calendar-check"></i> Réserver cet objet
                    </a>
                    @else
                    <span class="btn btn-secondary" style="flex: 1; min-width: 200px; cursor: default; opacity: 0.8;">
                        <i class="fas fa-info-circle"></i> Vous ne pouvez pas réserver vos propres objets
                    </span>
                    @endif
                    @if($objet->admin)
                    <a href="{{ route('public.loueurs.show', $objet->admin) }}" class="btn-loueur-profile" style="flex: 1; min-width: 200px;">
                        <i class="fas fa-user"></i> Profil du loueur
                    </a>
                    @endif
                </div>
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
    <div class="avis-section">
        <div class="avis-header">
            <h3>
                <i class="fas fa-star"></i> Avis clients
                @if($nombreAvis > 0)
                    <span style="color: #718096; font-size: 1rem; font-weight: 400;">({{ $nombreAvis }} avis)</span>
                @endif
            </h3>
            @if($nombreAvis > 0)
                <div class="avis-rating-summary">
                    <span class="star">★</span>
                    <span class="score">{{ number_format($noteMoyenne, 1) }}/5</span>
                </div>
            @endif
        </div>

        @if($avis->count() > 0)
            <div>
                @foreach($avis as $unAvis)
                    <div class="avis-item">
                        <div class="avis-header-item">
                            <div>
                                <div class="avis-stars">
                                    <div class="stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span class="{{ $i <= $unAvis->note ? 'star' : 'star-empty' }}">★</span>
                                        @endfor
                                    </div>
                                    <span class="score">{{ $unAvis->note }}/5</span>
                                </div>
                                <div class="avis-author">
                                    @if($unAvis->user)
                                        <strong>{{ $unAvis->user->prenoms }} {{ $unAvis->user->nom }}</strong>
                                    @else
                                        <strong>Client</strong>
                                    @endif
                                    • {{ $unAvis->created_at->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>
                        @if($unAvis->commentaire)
                            <p class="avis-comment">{{ $unAvis->commentaire }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            @if($avis->hasPages())
                <div style="margin-top: 2rem; text-align: center;">
                    {{ $avis->links('pagination::bootstrap-4') }}
                </div>
            @endif
        @else
            <div class="empty-avis">
                <i class="fas fa-star"></i>
                <p>Aucun avis pour le moment.</p>
                <p style="font-size: 0.9375rem; margin-top: 0.5rem;">Soyez le premier à donner votre avis !</p>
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
                        @php
                            // Déterminer quelle image utiliser pour l'objet similaire
                            $imageToUseSimilaire = $objetSimilaire->image;
                            if (!$imageToUseSimilaire && $objetSimilaire->type === 'service' && $objetSimilaire->categorie && $objetSimilaire->categorie->image) {
                                $imageToUseSimilaire = $objetSimilaire->categorie->image;
                            }
                        @endphp
                        @if($imageToUseSimilaire)
                            <img src="/{{ $imageToUseSimilaire }}" alt="{{ $objetSimilaire->nom }}">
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

