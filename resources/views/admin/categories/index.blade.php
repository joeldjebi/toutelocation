@include('admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Catégories disponibles</h1>
    <div class="alert alert-info mb-0" style="padding: 0.5rem 1rem; margin: 0;">
        <i class="fas fa-info-circle"></i> Les catégories sont partagées par tous les propriétaires
    </div>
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
        <h6 class="m-0 font-weight-bold text-primary">Liste des catégories</h6>
        <span class="badge badge-primary">{{ $categories->total() }} catégorie(s)</span>
    </div>
    <div class="card-body">
        <!-- Formulaire de filtre -->
        <form method="GET" action="{{ route('admin.categories.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="search">Rechercher par nom</label>
                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Rechercher une catégorie..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-search"></i> Rechercher
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @if(request('search'))
                <div class="mb-2">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-times"></i> Réinitialiser les filtres
                    </a>
                </div>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Nombre d'objets</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td><strong>{{ $category->nom }}</strong></td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td>
                                <span class="badge badge-info">{{ $category->objets()->count() }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-sm btn-info" title="Voir les détails">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <i class="fas fa-tags fa-2x text-gray-300 mb-2"></i>
                                <p class="text-muted mb-0">Aucune catégorie disponible.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div>
                <p class="text-muted mb-0">
                    Affichage de {{ $categories->firstItem() ?? 0 }} à {{ $categories->lastItem() ?? 0 }}
                    sur {{ $categories->total() }} catégorie(s)
                </p>
            </div>
            <div>
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>

@include('admin.layouts.footer')

