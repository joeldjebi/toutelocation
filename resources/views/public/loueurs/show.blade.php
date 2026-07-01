@extends('public.layouts.app')

@section('title', $admin->prenoms . ' ' . $admin->nom . ' - Profil Loueur')

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
        padding: 3rem 0;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .profile-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        opacity: 0.3;
    }
    .profile-header-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
        position: relative;
        z-index: 1;
        text-align: center;
    }
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 5px solid white;
        margin: 0 auto 1.5rem;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }
    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-avatar .avatar-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        color: #9ca3af;
        font-size: 3rem;
    }
    .profile-name {
        color: white;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    .breadcrumb-nav {
        margin-bottom: 1.5rem;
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
    .breadcrumb-nav span {
        color: #cbd5e0;
        margin: 0 0.5rem;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 1.25rem;
        transition: all 0.3s ease;
        border: 1px solid #f0f0f0;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 20px rgba(215, 21, 20, 0.15);
        border-color: #d71514;
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    .stat-icon.location {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
    }
    .stat-icon.star {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
    }
    .stat-icon.clock {
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: #4338ca;
    }
    .stat-content {
        flex: 1;
    }
    .stat-label {
        font-size: 0.875rem;
        color: #718096;
        margin-bottom: 0.5rem;
        font-weight: 500;
    }
    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a202c;
    }
    .listings-section {
        margin-top: 2rem;
    }
    .listings-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .listings-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
    }
    .objets-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    .objet-card {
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
    .objet-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 8px 24px rgba(215, 21, 20, 0.2);
        border-color: #d71514;
    }
    .objet-card-image {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
    }
    .objet-card-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.4s ease;
    }
    .objet-card:hover .objet-card-image img {
        transform: scale(1.1);
    }
    .objet-card-favorite {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        width: 36px;
        height: 36px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }
    .objet-card-favorite:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(215, 21, 20, 0.3);
    }
    .objet-card-favorite i {
        color: #cbd5e0;
        font-size: 1.125rem;
    }
    .objet-card-favorite.active i {
        color: #d71514;
    }
    .objet-card-body {
        padding: 1.25rem;
    }
    .objet-card-title {
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #1a202c;
        font-size: 1.0625rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .objet-card-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1rem;
        font-size: 0.8125rem;
        color: #718096;
    }
    .objet-card-meta-item {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }
    .objet-card-meta-item i {
        font-size: 0.875rem;
    }
    .objet-card-price {
        color: #d71514;
        font-weight: 700;
        font-size: 1.25rem;
    }
    .empty-listings {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .empty-listings i {
        font-size: 4rem;
        color: #cbd5e0;
        margin-bottom: 1.5rem;
    }
    .empty-listings p {
        font-size: 1.125rem;
        color: #718096;
        margin: 0;
    }
    @media (max-width: 768px) {
        .profile-name {
            font-size: 1.5rem;
        }
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .objets-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="breadcrumb-nav">
        <a href="{{ route('public.objets.index') }}">Page d'accueil</a>
        <span>/</span>
        <a href="{{ route('public.objets.index') }}">Profil</a>
        <span>/</span>
        <span>{{ $admin->prenoms }} {{ $admin->nom }}</span>
    </div>

    <!-- En-tête du profil -->
    <div class="profile-header">
        <div class="profile-header-content">
            <div class="profile-avatar">
                @if($admin->photo_profil)
                    <img src="/{{ $admin->photo_profil }}" alt="{{ $admin->prenoms }} {{ $admin->nom }}">
                @else
                    <div class="avatar-placeholder">
                        <i class="fas fa-user"></i>
                    </div>
                @endif
            </div>
            <h1 class="profile-name">{{ $admin->prenoms }} {{ $admin->nom }}</h1>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon location">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Nombre d'annonces</div>
                <div class="stat-value">{{ number_format($stats['total_objets']) }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon star">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Note moyenne sur avis</div>
                <div class="stat-value">
                    @if($stats['note_moyenne'])
                        {{ $stats['note_moyenne'] }}/5
                    @else
                        -
                    @endif
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon clock">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Inscrit depuis</div>
                <div class="stat-value" style="font-size: 1.125rem;">
                    {{ $stats['date_inscription'] }}
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des annonces -->
    <div class="listings-section">
        <div class="listings-header">
            <h2>Annonces du profil</h2>
        </div>

        @if($objets->count() > 0)
            <div class="objets-grid">
                @foreach($objets as $objet)
                    <a href="{{ route('public.objets.show', $objet) }}" class="objet-card">
                        <div class="objet-card-image">
                            @php
                                // Déterminer quelle image utiliser
                                $imageToUse = $objet->image;
                                if (!$imageToUse && $objet->type === 'service' && $objet->categorie && $objet->categorie->image) {
                                    $imageToUse = $objet->categorie->image;
                                }
                            @endphp
                            @if($imageToUse)
                                <img src="/{{ $imageToUse }}" alt="{{ $objet->nom }}">
                            @else
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #cbd5e0;">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif
                            <div class="objet-card-favorite">
                                <i class="far fa-heart"></i>
                            </div>
                        </div>
                        <div class="objet-card-body">
                            <div class="objet-card-title">{{ $objet->nom }}</div>
                            <div class="objet-card-meta">
                                <div class="objet-card-meta-item">
                                    <i class="fas fa-user"></i>
                                    <span>Particulier</span>
                                </div>
                                <div class="objet-card-meta-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Paiement sur toutelocation.com - Carte bancaire</span>
                                </div>
                                @if($objet->localisation)
                                <div class="objet-card-meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $objet->localisation }}</span>
                                </div>
                                @endif
                            </div>
                            <div class="objet-card-price">{{ number_format($objet->prix_location, 0) }} XOF par jour</div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($objets->hasPages())
                <div style="margin-top: 2rem; text-align: center;">
                    {{ $objets->links('pagination::bootstrap-4') }}
                </div>
            @endif

            <!-- Affichage du nombre total -->
            <div style="text-align: center; margin-top: 1rem; color: #718096; font-size: 0.9375rem;">
                {{ $objets->firstItem() }} - {{ $objets->lastItem() }} de {{ $objets->total() }} annonces
            </div>
        @else
            <div class="empty-listings">
                <i class="fas fa-box-open"></i>
                <p>Aucune annonce disponible pour le moment.</p>
            </div>
        @endif
    </div>
</div>
@endsection
