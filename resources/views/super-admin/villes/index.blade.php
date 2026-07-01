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
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-city"></i> Villes</h1>
    <a href="{{ route('super-admin.villes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouvelle ville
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
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des villes</h6>
        <span class="badge badge-primary">{{ $villes->total() }} ville(s)</span>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('super-admin.villes.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par nom ou pays..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="pays_id" class="form-control">
                        <option value="">Tous les pays</option>
                        @foreach($pays as $paysItem)
                            <option value="{{ $paysItem->id }}" {{ request('pays_id') == $paysItem->id ? 'selected' : '' }}>
                                {{ $paysItem->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort_by" class="form-control">
                        <option value="nom" {{ request('sort_by') == 'nom' ? 'selected' : '' }}>Nom</option>
                        <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date</option>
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
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Pays</th>
                        <th>Communes</th>
                        <th>Objets</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($villes as $ville)
                    <tr>
                        <td>{{ $ville->id }}</td>
                        <td><strong>{{ $ville->nom }}</strong></td>
                        <td>
                            @if($ville->pays)
                                <span class="badge badge-primary">{{ $ville->pays->nom }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><span class="badge badge-info">{{ $ville->communes_count }}</span></td>
                        <td><span class="badge badge-secondary">{{ $ville->objets_count }}</span></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('super-admin.villes.show', $ville->id) }}" class="btn btn-sm btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('super-admin.villes.edit', $ville->id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($ville->objets_count == 0 && $ville->communes_count == 0)
                                    <form action="{{ route('super-admin.villes.destroy', $ville->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette ville ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-danger" disabled title="Cette ville ne peut pas être supprimée car elle est utilisée">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Aucune ville trouvée</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($villes->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Affichage de {{ $villes->firstItem() }} à {{ $villes->lastItem() }} sur {{ $villes->total() }} villes
            </div>
            <div>
                {{ $villes->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
