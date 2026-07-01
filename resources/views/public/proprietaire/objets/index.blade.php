@extends('public.layouts.app')

@section('title', 'Mes objets et services')

@include('public.proprietaire.styles')
@push('styles')
<style>
    .objets-page-title { font-size: 1.25rem; font-weight: 700; color: #111827; margin-bottom: 0; }
    .objets-add-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: linear-gradient(135deg, #059669, #047857); color: #fff; border: none; border-radius: 10px; font-weight: 600; font-size: 0.875rem; text-decoration: none; box-shadow: 0 2px 8px rgba(5, 150, 105, 0.35); transition: transform 0.2s, box-shadow 0.2s; }
    .objets-add-btn:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(5, 150, 105, 0.4); }
    .proprio-section { background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); border: 1px solid #f0f0f0; overflow: hidden; }
    .proprio-section-header { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; background: #fafafa; }
    .proprio-section-header h2 { font-size: 0.95rem; font-weight: 600; color: #111827; margin: 0; }
    .objets-filters .form-control, .objets-filters .form-select { font-size: 0.85rem; border-radius: 8px; border-color: #e5e7eb; }
    .objets-filters .form-control:focus, .objets-filters .form-select:focus { border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15); }
    .objets-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1rem; padding: 1rem; }
    .objet-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; transition: border-color 0.2s, box-shadow 0.2s; }
    .objet-card:hover { border-color: #059669; box-shadow: 0 8px 24px -8px rgba(5, 150, 105, 0.2); }
    .objet-card-image { width: 100%; height: 140px; background: linear-gradient(145deg, #f3f4f6, #e5e7eb); display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .objet-card-image img { width: 100%; height: 100%; object-fit: cover; }
    .objet-card-image .no-image { color: #9ca3af; font-size: 2rem; }
    .objet-card-body { padding: 1rem; }
    .objet-card-title { font-size: 1rem; font-weight: 600; color: #111827; margin-bottom: 0.35rem; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .objet-card-meta { font-size: 0.8rem; color: #6b7280; margin-bottom: 0.5rem; }
    .objet-card-cat { display: inline-block; padding: 0.2rem 0.5rem; border-radius: 6px; background: #ecfdf5; color: #059669; font-size: 0.75rem; font-weight: 500; margin-bottom: 0.5rem; }
    .objet-card-price { font-size: 1.1rem; font-weight: 700; color: #059669; margin-bottom: 0.75rem; }
    .objet-card-badge { font-size: 0.7rem; padding: 0.25rem 0.5rem; border-radius: 8px; font-weight: 500; }
    .objet-card-badge.oui { background: #d1fae5; color: #065f46; }
    .objet-card-badge.non { background: #f3f4f6; color: #6b7280; }
    .objet-card-actions { display: flex; gap: 0.35rem; flex-wrap: wrap; padding-top: 0.75rem; border-top: 1px solid #f3f4f6; }
    .objet-card-actions .btn { padding: 0.35rem 0.6rem; font-size: 0.8rem; border-radius: 8px; }
    .objets-empty { text-align: center; padding: 2.5rem 1.5rem; color: #6b7280; }
    .objets-empty-icon { font-size: 3rem; color: #d1d5db; margin-bottom: 0.75rem; }
    .objets-empty p { font-size: 0.95rem; margin-bottom: 1rem; }
    .objets-pagination { padding: 1rem; border-top: 1px solid #f3f4f6; }
    @media (max-width: 576px) { .objets-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h1 class="objets-page-title"><i class="fas fa-box-open text-success me-2"></i>Mes objets et services</h1>
                <a href="{{ route('public.user.proprietaire.objets.create') }}" class="objets-add-btn">
                    <i class="fas fa-plus"></i> Ajouter un objet ou un service
                </a>
            </div>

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

            <div class="proprio-section mb-3">
                <div class="proprio-section-header">
                    <h2><i class="fas fa-filter me-2 text-muted"></i>Filtres</h2>
                </div>
                <div class="p-3 objets-filters">
                    <form method="GET" action="{{ route('public.user.proprietaire.objets.index') }}" class="row g-2">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher par nom..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="categorie_id" class="form-select form-select-sm">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories as $categorie)
                                    <option value="{{ $categorie->id }}" {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="type" class="form-select form-select-sm">
                                <option value="">Type</option>
                                <option value="objet" {{ request('type') == 'objet' ? 'selected' : '' }}>Objet</option>
                                <option value="service" {{ request('type') == 'service' ? 'selected' : '' }}>Service</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="disponible" class="form-select form-select-sm">
                                <option value="">Disponibilité</option>
                                <option value="1" {{ request('disponible') == '1' ? 'selected' : '' }}>Disponible</option>
                                <option value="0" {{ request('disponible') == '0' ? 'selected' : '' }}>Indisponible</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success btn-sm w-100"><i class="fas fa-search me-1"></i>Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="proprio-section">
                @if($objets->count() > 0)
                    <div class="objets-grid">
                        @foreach($objets as $objet)
                            <div class="objet-card">
                                <div class="objet-card-image">
                                    @if($objet->image)
                                        <img src="{{ asset($objet->image) }}" alt="{{ $objet->nom }}">
                                    @else
                                        <span class="no-image"><i class="fas fa-image"></i></span>
                                    @endif
                                </div>
                                <div class="objet-card-body">
                                    <h3 class="objet-card-title">{{ $objet->nom }}</h3>
                                    @if($objet->categorie)
                                        <span class="objet-card-cat">{{ $objet->categorie->nom }}</span>
                                    @endif
                                    <div class="objet-card-price">{{ number_format($objet->prix_location, 0, ',', ' ') }} FCFA</div>
                                    <span class="objet-card-badge {{ $objet->disponible ? 'oui' : 'non' }}">
                                        {{ $objet->disponible ? 'Disponible' : 'Indisponible' }}
                                    </span>
                                    <div class="objet-card-actions">
                                        <a href="{{ route('public.user.proprietaire.objets.show', $objet) }}" class="btn btn-outline-primary btn-sm" title="Voir"><i class="fas fa-eye"></i></a>
                                        @if(!($objetIdsAvecDemandeActive ?? collect())->contains($objet->id))
                                            <a href="{{ route('public.user.proprietaire.objets.edit', $objet) }}" class="btn btn-outline-warning btn-sm" title="Modifier"><i class="fas fa-edit"></i></a>
                                            <form action="{{ route('public.user.proprietaire.objets.destroy', $objet) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet objet ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                            </form>
                                        @else
                                            <span class="badge bg-secondary" title="Demande en attente ou en cours">Modif. indisponible</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="objets-pagination d-flex justify-content-center">
                        {{ $objets->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="objets-empty">
                        <div class="objets-empty-icon"><i class="fas fa-box-open"></i></div>
                        <p class="mb-0">Aucun objet ou service pour le moment.</p>
                        <a href="{{ route('public.user.proprietaire.objets.create') }}" class="objets-add-btn">
                            <i class="fas fa-plus"></i> Ajouter mon premier objet ou service
                        </a>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection
