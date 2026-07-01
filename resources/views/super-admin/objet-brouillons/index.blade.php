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
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-file-alt"></i> Objets Brouillons</h1>
    <a href="{{ route('super-admin.objet-brouillons.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Créer un brouillon
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des brouillons</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('super-admin.objet-brouillons.index') }}" class="mb-4">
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
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Catégorie</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($brouillons as $brouillon)
                    <tr>
                        <td>{{ $brouillon->nom }}</td>
                        <td>
                            <span class="badge {{ $brouillon->type == 'service' ? 'badge-info' : 'badge-secondary' }}">
                                {{ $brouillon->type == 'service' ? 'Service' : 'Objet' }}
                            </span>
                        </td>
                        <td>{{ $brouillon->categorie->nom ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('super-admin.objet-brouillons.show', $brouillon) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                            <a href="{{ route('super-admin.objet-brouillons.edit', $brouillon) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            <form action="{{ route('super-admin.objet-brouillons.destroy', $brouillon) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce brouillon ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Aucun brouillon trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($brouillons->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Affichage de {{ $brouillons->firstItem() }} à {{ $brouillons->lastItem() }} sur {{ $brouillons->total() }} brouillons
            </div>
            <div>
                {{ $brouillons->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
