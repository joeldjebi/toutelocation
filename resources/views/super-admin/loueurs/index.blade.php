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
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user-tie"></i> Loueurs</h1>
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
        <h6 class="m-0 font-weight-bold text-primary">Liste des loueurs</h6>
        <span class="badge badge-primary">{{ $loueurs->total() }} loueur(s)</span>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('super-admin.loueurs.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par nom, structure, email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="sort_by" class="form-control">
                        <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date d'inscription</option>
                        <option value="nom" {{ request('sort_by') == 'nom' ? 'selected' : '' }}>Nom</option>
                        <option value="nom_structure" {{ request('sort_by') == 'nom_structure' ? 'selected' : '' }}>Structure</option>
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
                        <th>Nom & Prénom</th>
                        <th>Structure</th>
                        <th>Email</th>
                        <th>Objets</th>
                        <th>Réservations</th>
                        <th>Balance</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loueurs as $loueur)
                    <tr>
                        <td>{{ $loueur->id }}</td>
                        <td>{{ $loueur->prenoms }} {{ $loueur->nom }}</td>
                        <td>{{ $loueur->nom_structure }}</td>
                        <td>{{ $loueur->email }}</td>
                        <td><span class="badge badge-info">{{ $loueur->objets_count }}</span></td>
                        <td><span class="badge badge-success">{{ $loueur->reservations_count }}</span></td>
                        <td>{{ number_format($loueur->balance, 0) }} XOF</td>
                        <td>
                            @if($loueur->is_super_admin)
                                <span class="badge badge-primary">Super Admin</span>
                            @elseif($loueur->actif ?? true)
                                <span class="badge badge-success">Actif</span>
                            @else
                                <span class="badge badge-secondary">Inactif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('super-admin.loueurs.show', $loueur) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                                @if(!$loueur->is_super_admin)
                                    <form action="{{ route('super-admin.loueurs.toggle-actif', $loueur) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ ($loueur->actif ?? true) ? 'btn-warning' : 'btn-success' }}"
                                                title="{{ ($loueur->actif ?? true) ? 'Désactiver' : 'Activer' }}"
                                                onclick="return confirm('Êtes-vous sûr de vouloir {{ ($loueur->actif ?? true) ? 'désactiver' : 'activer' }} ce loueur ?');">
                                            <i class="fas {{ ($loueur->actif ?? true) ? 'fa-ban' : 'fa-check' }}"></i>
                                            {{ ($loueur->actif ?? true) ? 'Désactiver' : 'Activer' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('super-admin.loueurs.destroy', $loueur) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                title="Supprimer"
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce loueur ? Cette action est irréversible et supprimera également tous ses objets et leurs images.');">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">Aucun loueur trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($loueurs->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Affichage de {{ $loueurs->firstItem() }} à {{ $loueurs->lastItem() }} sur {{ $loueurs->total() }} loueurs
            </div>
            <div>
                {{ $loueurs->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
