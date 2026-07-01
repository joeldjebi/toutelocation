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
    .badge-statut {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
    .badge-urgent {
        background-color: #e74a3b;
        color: white;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-exclamation-triangle"></i> Litiges</h1>
</div>

{{-- Statistiques --}}
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Ouverts</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['ouverts'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-folder-open fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">En cours</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['en_cours'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-spinner fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Urgents</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['urgents'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des litiges</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('super-admin.litiges.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par sujet, description, utilisateur..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="statut" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="ouvert" {{ request('statut') == 'ouvert' ? 'selected' : '' }}>Ouvert</option>
                        <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                        <option value="resolu" {{ request('statut') == 'resolu' ? 'selected' : '' }}>Résolu</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="priorite" class="form-control">
                        <option value="">Toutes les priorités</option>
                        <option value="normale" {{ request('priorite') == 'normale' ? 'selected' : '' }}>Normale</option>
                        <option value="urgente" {{ request('priorite') == 'urgente' ? 'selected' : '' }}>Urgente</option>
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
                        <th>Sujet</th>
                        <th>Objet</th>
                        <th>Client</th>
                        <th>Loueur</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($litiges as $litige)
                    <tr>
                        <td>{{ $litige->id }}</td>
                        <td>{{ Str::limit($litige->sujet, 50) }}</td>
                        <td>{{ $litige->reservation->objet->nom ?? 'N/A' }}</td>
                        <td>{{ $litige->user->prenoms ?? '' }} {{ $litige->user->nom ?? '' }}</td>
                        <td>{{ $litige->reservation->objet->admin->nom_structure ?? 'N/A' }}</td>
                        <td>
                            @if($litige->priorite == 'urgente')
                                <span class="badge badge-danger">Urgent</span>
                            @else
                                <span class="badge badge-secondary">Normale</span>
                            @endif
                        </td>
                        <td>
                            @if($litige->statut == 'ouvert')
                                <span class="badge badge-primary">Ouvert</span>
                            @elseif($litige->statut == 'en_cours')
                                <span class="badge badge-warning">En cours</span>
                            @elseif($litige->statut == 'resolu')
                                <span class="badge badge-success">Résolu</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($litige->statut) }}</span>
                            @endif
                        </td>
                        <td>{{ $litige->date_ouverture->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('super-admin.litiges.show', $litige) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">Aucun litige trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($litiges->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Affichage de {{ $litiges->firstItem() }} à {{ $litiges->lastItem() }} sur {{ $litiges->total() }} litiges
            </div>
            <div>
                {{ $litiges->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
