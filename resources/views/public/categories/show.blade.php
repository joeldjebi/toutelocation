@extends('public.layouts.app')

@section('title', 'Catégorie : ' . $categorie->nom)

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
    .categorie-header {
        background: linear-gradient(135deg, #d71514 0%, #b81211 100%);
        color: white;
        padding: 3rem 0;
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .categorie-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);
        animation: float 6s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }
    .categorie-header-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
        position: relative;
        z-index: 1;
        animation: fadeInDown 0.8s ease-out;
    }
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .categorie-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }
    .categorie-header p {
        font-size: 1.125rem;
        opacity: 0.95;
        margin-bottom: 1.5rem;
    }
    .categorie-stats {
        display: flex;
        justify-content: center;
        gap: 2rem;
        flex-wrap: wrap;
        margin-top: 1.5rem;
    }
    .categorie-stat {
        text-align: center;
        padding: 1rem 1.5rem;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .categorie-stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    .categorie-stat-label {
        font-size: 0.875rem;
        opacity: 0.9;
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
    .breadcrumb-nav span {
        color: #cbd5e0;
        margin: 0 0.5rem;
    }
    .filters {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        margin-bottom: 1.5rem;
        border: 1px solid #f0f0f0;
    }
    .filters-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 1rem;
        align-items: end;
    }
    .form-group label {
        font-weight: 500;
        color: #2d3748;
        margin-bottom: 0.375rem;
        font-size: 0.8125rem;
    }
    .form-control {
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.625rem 0.875rem;
        transition: all 0.2s;
        font-size: 0.875rem;
    }
    .form-control:focus {
        border-color: #d71514;
        box-shadow: 0 0 0 3px rgba(215, 21, 20, 0.1);
        outline: none;
    }
    .sort-filter-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding: 1rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .sort-select {
        padding: 0.75rem 1rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.9375rem;
        color: #2d3748;
        background: white;
        cursor: pointer;
    }
    .sort-select:focus {
        border-color: #d71514;
        outline: none;
    }
    .objets-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }
    .objet-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #f0f0f0;
        position: relative;
        animation: fadeInUp 0.6s ease-out;
    }
    .objet-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 12px 32px rgba(215, 21, 20, 0.2);
        border-color: #d71514;
    }
    .objet-image {
        width: 100%;
        height: 180px;
        object-fit: cover;
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }
    .objet-card:hover .objet-image {
        transform: scale(1.08);
        filter: brightness(1.1) saturate(1.1);
    }
    .objet-rating-badge {
        position: absolute;
        top: 0.5rem;
        left: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.625rem;
        background: linear-gradient(135deg, rgba(254, 243, 199, 0.98) 0%, rgba(251, 191, 36, 0.95) 100%);
        border-radius: 6px;
        z-index: 10;
        backdrop-filter: blur(4px);
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
        transition: all 0.3s ease;
        animation: slideInLeft 0.5s ease-out;
    }
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-10px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    .objet-card:hover .objet-rating-badge {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
    }
    .objet-rating-badge .rating-star {
        color: #f59e0b;
        font-size: 0.75rem;
        animation: pulse 2s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.2);
            opacity: 0.8;
        }
    }
    .objet-rating-badge .rating-score {
        color: #92400e;
        font-size: 0.6875rem;
        font-weight: 600;
    }
    .objet-rating-badge .rating-count {
        color: #92400e;
        font-size: 0.625rem;
    }
    .availability-badge {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.6875rem;
        font-weight: 600;
        z-index: 5;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        animation: slideInRight 0.5s ease-out;
    }
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(10px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    .objet-card:hover .availability-badge {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }
    .objet-card-body {
        padding: 1.25rem;
    }
    .objet-categorie {
        font-size: 0.75rem;
        color: #718096;
        margin-bottom: 0.5rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .objet-nom {
        font-size: 1.0625rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.625rem;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .objet-prix {
        font-size: 1.375rem;
        font-weight: 700;
        background: linear-gradient(135deg, #d71514 0%, #b81211 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }
    .objet-card:hover .objet-prix {
        transform: scale(1.05);
    }
    .objet-prix-label {
        font-size: 0.8125rem;
        font-weight: 400;
        color: #718096;
        -webkit-text-fill-color: #718096;
    }
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #718096;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        opacity: 0.4;
        color: #cbd5e0;
    }
    .empty-state h3 {
        font-size: 1.5rem;
        margin-bottom: 0.75rem;
        color: #2d3748;
    }
    .pagination-wrapper {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin-top: 1.5rem;
        padding: 1.5rem 0;
    }
    .pagination .page-item.active .page-link {
        background-color: #d71514;
        border-color: #d71514;
        color: white;
    }
    .pagination .page-link {
        color: #4a5568;
        border-color: #e2e8f0;
        padding: 0.5rem 0.75rem;
        transition: all 0.2s;
    }
    .pagination .page-link:hover {
        background-color: #f7fafc;
        border-color: #d71514;
        color: #d71514;
    }
    .pagination-info {
        text-align: center;
        color: #718096;
        font-size: 0.875rem;
        margin-top: 1.25rem;
        font-weight: 400;
    }
    .btn-primary {
        font-weight: 500;
        letter-spacing: 0.3px;
        background: linear-gradient(135deg, #d71514 0%, #b81211 100%);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }
    .btn-primary:hover::before {
        left: 100%;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(215, 21, 20, 0.4);
        background: linear-gradient(135deg, #b81211 0%, #d71514 100%);
    }
    @media (max-width: 768px) {
        .filters-row {
            grid-template-columns: 1fr;
        }
        .categorie-header h1 {
            font-size: 2rem;
        }
        .categorie-header p {
            font-size: 1rem;
        }
        .categorie-stats {
            gap: 1rem;
        }
        .sort-filter-bar {
            flex-direction: column;
            align-items: stretch;
        }
        .objets-grid {
            gap: 1rem;
        }
    }
</style>
@endpush

@section('content')
<!-- En-tête de la catégorie -->
<div class="categorie-header">
    <div class="categorie-header-content">
        <h1><i class="fas fa-tag"></i> {{ $categorie->nom }}</h1>
        @if($categorie->description)
            <p>{{ $categorie->description }}</p>
        @else
            <p>Découvrez tous les objets disponibles dans cette catégorie</p>
        @endif
        <div class="categorie-stats">
            <div class="categorie-stat">
                <div class="categorie-stat-number">{{ $statsCategorie['total_objets'] }}</div>
                <div class="categorie-stat-label">Objet(s) disponible(s)</div>
            </div>
            @if($statsCategorie['note_moyenne'] > 0)
            <div class="categorie-stat">
                <div class="categorie-stat-number">{{ $statsCategorie['note_moyenne'] }}/5</div>
                <div class="categorie-stat-label">Note moyenne</div>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="container">
    <!-- Breadcrumbs -->
    <div class="breadcrumb-nav">
        <a href="{{ route('public.objets.index') }}">
            <i class="fas fa-home"></i> Accueil
        </a>
        <span>/</span>
        <a href="{{ route('public.objets.index') }}">Catalogue</a>
        <span>/</span>
        <span style="color: #2d3748; font-weight: 600;">{{ $categorie->nom }}</span>
    </div>

    <!-- Barre de tri -->
    <form method="GET" action="{{ route('public.categories.show', $categorie) }}" id="sortForm">
        @if(request('search'))
            <input type="hidden" name="search" value="{{ request('search') }}">
        @endif
        @if(request('prix_max'))
            <input type="hidden" name="prix_max" value="{{ request('prix_max') }}">
        @endif
        @if(request('date_debut'))
            <input type="hidden" name="date_debut" value="{{ request('date_debut') }}">
        @endif
        @if(request('date_fin'))
            <input type="hidden" name="date_fin" value="{{ request('date_fin') }}">
        @endif
        @if(request('note_min'))
            <input type="hidden" name="note_min" value="{{ request('note_min') }}">
        @endif
        <div class="sort-filter-bar">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <label for="sort" style="font-weight: 500; color: #2d3748;">Trier par :</label>
                <select name="sort" id="sort" class="sort-select" onchange="document.getElementById('sortForm').submit()">
                    <option value="recent" {{ request('sort') == 'recent' || !request('sort') ? 'selected' : '' }}>Plus récents</option>
                    <option value="prix_croissant" {{ request('sort') == 'prix_croissant' ? 'selected' : '' }}>Prix croissant</option>
                    <option value="prix_decroissant" {{ request('sort') == 'prix_decroissant' ? 'selected' : '' }}>Prix décroissant</option>
                    <option value="popularite" {{ request('sort') == 'popularite' ? 'selected' : '' }}>Plus populaires</option>
                    <option value="note" {{ request('sort') == 'note' ? 'selected' : '' }}>Meilleures notes</option>
                </select>
            </div>
        </div>
    </form>

    <!-- Filtres -->
    <div class="filters">
        <form method="GET" action="{{ route('public.categories.show', $categorie) }}">
            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif
            @if(request('date_debut'))
                <input type="hidden" name="date_debut" value="{{ request('date_debut') }}">
            @endif
            @if(request('date_fin'))
                <input type="hidden" name="date_fin" value="{{ request('date_fin') }}">
            @endif
            @if(request('note_min'))
                <input type="hidden" name="note_min" value="{{ request('note_min') }}">
            @endif
            <div class="filters-row">
                <div class="form-group">
                    <label class="form-label">Rechercher</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Nom de l'objet..."
                           value="{{ request('search') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Prix max (XOF)</label>
                    <input type="number"
                           name="prix_max"
                           class="form-control"
                           placeholder="Prix maximum"
                           value="{{ request('prix_max') }}"
                           step="1">
                </div>
                <div class="form-group">
                    <label class="form-label">Note minimale</label>
                    <select name="note_min" class="form-control">
                        <option value="">Toutes les notes</option>
                        <option value="4" {{ request('note_min') == '4' ? 'selected' : '' }}>4 étoiles et plus</option>
                        <option value="3" {{ request('note_min') == '3' ? 'selected' : '' }}>3 étoiles et plus</option>
                        <option value="2" {{ request('note_min') == '2' ? 'selected' : '' }}>2 étoiles et plus</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                </div>
            </div>
            @if(request()->anyFilled(['search', 'prix_max', 'note_min']))
                <div class="mt-2">
                    <a href="{{ route('public.categories.show', $categorie) }}" class="btn btn-secondary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                        <i class="fas fa-times"></i> Réinitialiser les filtres
                    </a>
                </div>
            @endif
        </form>
    </div>

    @if($objets->count() > 0)
        <div id="objets-list" class="objets-grid">
            @foreach($objets as $objet)
                <div class="objet-card" data-objet-id="{{ $objet->id }}">
                    <div class="availability-badge">
                        <i class="fas fa-check-circle"></i> Disponible
                    </div>
                    @if($objet->image)
                        <div style="position: relative; display: block;">
                            <img src="/{{ $objet->image }}"
								 alt="{{ $objet->nom }}"
								 class="objet-image">
                            @if(isset($objet->nombre_avis) && $objet->nombre_avis > 0)
                                <div class="objet-rating-badge">
                                    <span class="rating-star">★</span>
                                    <span class="rating-score">{{ number_format($objet->note_moyenne ?? 0, 1) }}/5</span>
                                    <span class="rating-count">({{ $objet->nombre_avis }})</span>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="objet-image" style="display: flex; align-items: center; justify-content: center; color: #cbd5e0; position: relative;">
                            <i class="fas fa-image fa-3x"></i>
                            @if(isset($objet->nombre_avis) && $objet->nombre_avis > 0)
                                <div class="objet-rating-badge">
                                    <span class="rating-star">★</span>
                                    <span class="rating-score">{{ number_format($objet->note_moyenne ?? 0, 1) }}/5</span>
                                    <span class="rating-count">({{ $objet->nombre_avis }})</span>
                                </div>
                            @endif
                        </div>
                    @endif
                    <div class="objet-card-body">
                        <div class="objet-categorie">{{ $categorie->nom }}</div>
                        <h3 class="objet-nom">{{ $objet->nom }}</h3>
                        <div class="objet-prix">
                            {{ number_format($objet->prix_location, 0) }} <span class="objet-prix-label">XOF/jour</span>
                        </div>
                        <a href="{{ route('public.objets.show', $objet) }}" class="btn btn-primary" style="width: 100%;">
                            Voir les détails
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination-wrapper">
            {{ $objets->appends(request()->query())->links('pagination::bootstrap-4') }}
            @if($objets->total() > 0)
                <div class="pagination-info">
                    Affichage de {{ $objets->firstItem() }} à {{ $objets->lastItem() }} sur {{ $objets->total() }} objet(s)
                </div>
            @endif
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h3>Aucun objet disponible</h3>
            <p>Aucun objet ne correspond à vos critères de recherche dans cette catégorie.</p>
            <a href="{{ route('public.objets.index') }}" class="btn btn-primary" style="margin-top: 1.5rem;">
                <i class="fas fa-arrow-left"></i> Retour au catalogue
            </a>
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Scroll automatique vers la liste des objets si nécessaire
        const objetsList = document.getElementById('objets-list');
        if (objetsList && window.location.search.includes('sort=')) {
            setTimeout(() => {
                const offsetTop = objetsList.offsetTop - 100;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }, 100);
        }
    });
</script>
@endpush
@endsection

