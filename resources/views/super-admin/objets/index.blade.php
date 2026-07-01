@include('super-admin.layouts.header')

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
        background-color: #2c3e50;
        border-color: #2c3e50;
        color: white;
        font-weight: 600;
    }
    .gap-1 {
        gap: 0.25rem;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-box"></i> Objets</h1>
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
        <form method="GET" action="{{ route('super-admin.objets.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par nom ou description..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="disponible" class="form-control">
                        <option value="">Tous</option>
                        <option value="1" {{ request('disponible') == '1' ? 'selected' : '' }}>Disponible</option>
                        <option value="0" {{ request('disponible') == '0' ? 'selected' : '' }}>Indisponible</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort_by" class="form-control">
                        <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date</option>
                        <option value="nom" {{ request('sort_by') == 'nom' ? 'selected' : '' }}>Nom</option>
                        <option value="prix_location" {{ request('sort_by') == 'prix_location' ? 'selected' : '' }}>Prix</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Loueur</th>
                        <th>Prix</th>
                        <th>Disponibilité</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($objets as $objet)
                    <tr>
                        <td>
                            <img src="/{{ $objet->image }}" alt="{{ $objet->nom }}" style="width: 50px; height: 50px; object-fit: cover;">
                        </td>
                        <td>{{ $objet->nom }}</td>
                        <td>{{ $objet->categorie->nom }}</td>
                        <td>{{ $objet->admin->nom_structure }}</td>
                        <td>{{ number_format($objet->prix_location, 0) }} XOF</td>
                        <td>
                            @if($objet->disponible)
                                <span class="badge badge-success">Disponible</span>
                            @else
                                <span class="badge badge-secondary">Indisponible</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('super-admin.objets.show', $objet) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                                <form action="{{ route('super-admin.objets.toggle-disponible', $objet) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $objet->disponible ? 'btn-warning' : 'btn-success' }}"
                                            title="{{ $objet->disponible ? 'Désactiver' : 'Activer' }}"
                                            onclick="return confirm('Êtes-vous sûr de vouloir {{ $objet->disponible ? 'désactiver' : 'activer' }} cet objet ?');">
                                        <i class="fas {{ $objet->disponible ? 'fa-ban' : 'fa-check' }}"></i>
                                        {{ $objet->disponible ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>
                                <form action="{{ route('super-admin.objets.destroy', $objet) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            title="Supprimer"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet objet ? Cette action est irréversible et supprimera également l\'image associée.');">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Aucun objet trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($objets->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Affichage de {{ $objets->firstItem() }} à {{ $objets->lastItem() }} sur {{ $objets->total() }} objets
            </div>
            <div>
                {{ $objets->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
