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
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-globe"></i> Pays</h1>
    <a href="{{ route('super-admin.pays.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouveau pays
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
        <h6 class="m-0 font-weight-bold text-primary">Liste des pays</h6>
        <span class="badge badge-primary">{{ $pays->total() }} pays</span>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('super-admin.pays.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par nom ou code..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="sort_by" class="form-control">
                        <option value="nom" {{ request('sort_by') == 'nom' ? 'selected' : '' }}>Nom</option>
                        <option value="code" {{ request('sort_by') == 'code' ? 'selected' : '' }}>Code</option>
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
                        <th>Code</th>
                        <th>Nombre de villes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pays as $paysItem)
                    <tr>
                        <td>{{ $paysItem->id }}</td>
                        <td><strong>{{ $paysItem->nom }}</strong></td>
                        <td>
                            @if($paysItem->code)
                                <span class="badge badge-info">{{ $paysItem->code }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><span class="badge badge-secondary">{{ $paysItem->villes_count }}</span></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('super-admin.pays.show', $paysItem) }}" class="btn btn-sm btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('super-admin.pays.edit', $paysItem) }}" class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($paysItem->villes_count == 0)
                                    <form action="{{ route('super-admin.pays.destroy', $paysItem) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce pays ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-danger" disabled title="Ce pays ne peut pas être supprimé car il est utilisé par {{ $paysItem->villes_count }} ville(s)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Aucun pays trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pays->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Affichage de {{ $pays->firstItem() }} à {{ $pays->lastItem() }} sur {{ $pays->total() }} pays
            </div>
            <div>
                {{ $pays->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
