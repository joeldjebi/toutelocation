@include('admin.layouts.header')

<style>
    .pagination {
        margin-bottom: 0;
    }
    .page-link {
        color: #5a5c69;
        border-color: #e3e6f0;
        padding: 0.5rem 0.75rem;
        transition: all 0.2s;
    }
    .page-link:hover {
        color: #3a3b45;
        background-color: #eaecf4;
        border-color: #d1d3e2;
    }
    .page-item.active .page-link {
        background-color: #4e73df;
        border-color: #4e73df;
        color: white;
        font-weight: 600;
    }
    .page-item.disabled .page-link {
        color: #858796;
        background-color: #fff;
        border-color: #e3e6f0;
        cursor: not-allowed;
    }
    .pagination .page-link i {
        font-size: 0.75rem;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Catalogue d'objets</h1>
    <a href="{{ route('admin.objets.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajouter un objet ou un service
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Liste des objets</h6>
        <span class="badge badge-primary">{{ $objets->total() }} objet(s)</span>
    </div>
    <div class="card-body">
        <!-- Formulaire de filtres -->
        <form method="GET" action="{{ route('admin.objets.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="search">Rechercher par nom</label>
                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Nom de l'objet..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="categorie_id">Catégorie</label>
                        <select name="categorie_id" id="categorie_id" class="form-control">
                            <option value="">Toutes</option>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}" {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                    {{ $categorie->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="disponible">Disponibilité</label>
                        <select name="disponible" id="disponible" class="form-control">
                            <option value="">Tous</option>
                            <option value="1" {{ request('disponible') == '1' ? 'selected' : '' }}>Disponible</option>
                            <option value="0" {{ request('disponible') == '0' ? 'selected' : '' }}>Indisponible</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="etat">État</label>
                        <select name="etat" id="etat" class="form-control">
                            <option value="">Tous</option>
                            <option value="neuf" {{ request('etat') == 'neuf' ? 'selected' : '' }}>Neuf</option>
                            <option value="bon_etat" {{ request('etat') == 'bon_etat' ? 'selected' : '' }}>Bon état</option>
                            <option value="usage" {{ request('etat') == 'usage' ? 'selected' : '' }}>Usage</option>
                            <option value="endommage" {{ request('etat') == 'endommage' ? 'selected' : '' }}>Endommagé</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-search"></i> Filtrer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @if(request()->anyFilled(['search', 'categorie_id', 'disponible', 'etat']))
                <div class="mb-2">
                    <a href="{{ route('admin.objets.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-times"></i> Réinitialiser les filtres
                    </a>
                </div>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix location</th>
                        <th>Avis</th>
                        <th>Disponible</th>
                        <th>État</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($objets as $objet)
                        <tr>
                            <td>
                                @if($objet->image)
                                    <img src="/{{ $objet->image }}"
                                         alt="{{ $objet->nom }}"
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <span class="text-muted">Aucune image</span>
                                @endif
                            </td>
                            <td>{{ $objet->nom }}</td>
                            <td>{{ $objet->categorie ? $objet->categorie->nom : '-' }}</td>
                            <td>{{ number_format($objet->prix_location, 0) }} XOF</td>
                            <td>
                                @if(isset($objet->nombre_avis_total) && $objet->nombre_avis_total > 0)
                                    <a href="{{ route('admin.avis.index', ['objet_id' => $objet->id]) }}" style="text-decoration: none; color: inherit;">
                                        @if(isset($objet->nombre_avis) && $objet->nombre_avis > 0)
                                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                <span style="color: #fbbf24; font-size: 1rem;">★</span>
                                                <strong style="color: #2d3748;">{{ number_format($objet->note_moyenne ?? 0, 1) }}/5</strong>
                                                <span style="color: #858796; font-size: 0.875rem;">({{ $objet->nombre_avis }})</span>
                                            </div>
                                            @if($objet->nombre_avis_total > $objet->nombre_avis)
                                                <div style="font-size: 0.75rem; color: #f6c23e; margin-top: 0.25rem;">
                                                    <i class="fas fa-clock"></i> {{ $objet->nombre_avis_total - $objet->nombre_avis }} en attente
                                                </div>
                                            @endif
                                        @else
                                            <div style="font-size: 0.75rem; color: #f6c23e;">
                                                <i class="fas fa-clock"></i> {{ $objet->nombre_avis_total }} en attente
                                            </div>
                                        @endif
                                    </a>
                                @else
                                    <span style="color: #858796; font-size: 0.875rem;">
                                        <i class="fas fa-star" style="opacity: 0.3;"></i> Aucun avis
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($objet->disponible)
                                    <span class="badge badge-success">Oui</span>
                                @else
                                    <span class="badge badge-danger">Non</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $etats = [
                                        'neuf' => 'Neuf',
                                        'bon_etat' => 'Bon état',
                                        'usage' => 'Usage',
                                        'endommage' => 'Endommagé'
                                    ];
                                @endphp
                                {{ $etats[$objet->etat] ?? $objet->etat }}
                            </td>
                            <td>
                                <a href="{{ route('admin.objets.show', $objet) }}" class="btn btn-sm btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!($objetIdsAvecDemandeActive ?? collect())->contains($objet->id))
                                    <a href="{{ route('admin.objets.edit', $objet) }}" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.objets.destroy', $objet) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet objet ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="badge badge-secondary" title="Demande en attente ou en cours">Modif. indisponible</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Aucun objet dans le catalogue</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination améliorée -->
        @if($objets->hasPages())
        <div class="mt-4 pt-3 border-top">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <span class="text-muted mr-3">
                            <i class="fas fa-info-circle"></i>
                            Affichage de <strong>{{ $objets->firstItem() ?? 0 }}</strong> à <strong>{{ $objets->lastItem() ?? 0 }}</strong>
                            sur <strong>{{ $objets->total() }}</strong> objet(s)
                        </span>
                        @if($objets->total() > 0)
                            <span class="badge badge-light">
                                Page {{ $objets->currentPage() }} sur {{ $objets->lastPage() }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <nav aria-label="Pagination des objets">
                        <ul class="pagination justify-content-end mb-0">
                            {{-- Lien Précédent --}}
                            @if ($objets->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        <i class="fas fa-chevron-left"></i> Précédent
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $objets->previousPageUrl() }}" rel="prev">
                                        <i class="fas fa-chevron-left"></i> Précédent
                                    </a>
                                </li>
                            @endif

                            {{-- Liens de pagination intelligents --}}
                            @php
                                $currentPage = $objets->currentPage();
                                $lastPage = $objets->lastPage();
                                $startPage = max(1, $currentPage - 2);
                                $endPage = min($lastPage, $currentPage + 2);
                            @endphp

                            {{-- Première page --}}
                            @if($startPage > 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $objets->url(1) }}">1</a>
                                </li>
                                @if($startPage > 2)
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                @endif
                            @endif

                            {{-- Pages autour de la page courante --}}
                            @for ($page = $startPage; $page <= $endPage; $page++)
                                @if ($page == $currentPage)
                                    <li class="page-item active">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $objets->url($page) }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endfor

                            {{-- Dernière page --}}
                            @if($endPage < $lastPage)
                                @if($endPage < $lastPage - 1)
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                @endif
                                <li class="page-item">
                                    <a class="page-link" href="{{ $objets->url($lastPage) }}">{{ $lastPage }}</a>
                                </li>
                            @endif

                            {{-- Lien Suivant --}}
                            @if ($objets->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $objets->nextPageUrl() }}" rel="next">
                                        Suivant <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        Suivant <i class="fas fa-chevron-right"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        @else
        <div class="mt-4 pt-3 border-top">
            <p class="text-muted mb-0 text-center">
                <i class="fas fa-info-circle"></i>
                Affichage de <strong>{{ $objets->count() }}</strong> objet(s)
            </p>
        </div>
        @endif
    </div>
</div>

@include('admin.layouts.footer')

