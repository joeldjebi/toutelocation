@include('admin.layouts.header')

<style>
    .badge-statut {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
    .badge-ouvert {
        background-color: #4e73df;
        color: white;
    }
    .badge-en_cours {
        background-color: #f6c23e;
        color: #1f2937;
    }
    .badge-resolu {
        background-color: #1cc88a;
        color: white;
    }
    .badge-ferme {
        background-color: #858796;
        color: white;
    }
    .badge-priorite {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-weight: 600;
    }
    .badge-urgente {
        background-color: #e74a3b;
        color: white;
    }
    .badge-haute {
        background-color: #f39c12;
        color: white;
    }
    .badge-moyenne {
        background-color: #f6c23e;
        color: #1f2937;
    }
    .badge-basse {
        background-color: #858796;
        color: white;
    }
    .stat-card {
        border-left: 4px solid;
    }
    .stat-card.ouvert {
        border-left-color: #4e73df;
    }
    .stat-card.en_cours {
        border-left-color: #f6c23e;
    }
    .stat-card.resolu {
        border-left-color: #1cc88a;
    }
    .stat-card.urgent {
        border-left-color: #e74a3b;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Gestion des litiges</h1>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

{{-- Statistiques --}}
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 stat-card ouvert">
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
        <div class="card border-left-warning shadow h-100 py-2 stat-card en_cours">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">En cours</div>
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
        <div class="card border-left-success shadow h-100 py-2 stat-card resolu">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Résolus</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['resolus'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2 stat-card urgent">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Urgents</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['urgents'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filtres</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.litiges.index') }}">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Rechercher</label>
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="Sujet, description..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Statut</label>
                        <select name="statut" class="form-control">
                            <option value="">Tous les statuts</option>
                            <option value="ouvert" {{ request('statut') == 'ouvert' ? 'selected' : '' }}>Ouvert</option>
                            <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                            <option value="resolu" {{ request('statut') == 'resolu' ? 'selected' : '' }}>Résolu</option>
                            <option value="ferme" {{ request('statut') == 'ferme' ? 'selected' : '' }}>Fermé</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Priorité</label>
                        <select name="priorite" class="form-control">
                            <option value="">Toutes les priorités</option>
                            <option value="basse" {{ request('priorite') == 'basse' ? 'selected' : '' }}>Basse</option>
                            <option value="moyenne" {{ request('priorite') == 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                            <option value="haute" {{ request('priorite') == 'haute' ? 'selected' : '' }}>Haute</option>
                            <option value="urgente" {{ request('priorite') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search"></i> Filtrer
                        </button>
                    </div>
                </div>
            </div>
            @if(request()->anyFilled(['search', 'statut', 'priorite']))
                <a href="{{ route('admin.litiges.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-times"></i> Réinitialiser
                </a>
            @endif
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des litiges</h6>
    </div>
    <div class="card-body">
        @if($litiges->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Sujet</th>
                            <th>Client</th>
                            <th>Réservation</th>
                            <th>Priorité</th>
                            <th>Statut</th>
                            <th>Date ouverture</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($litiges as $litige)
                            <tr>
                                <td>#{{ $litige->id }}</td>
                                <td>
                                    <strong>{{ $litige->sujet }}</strong>
                                    @if($litige->messages->count() > 0)
                                        <br><small class="text-muted">
                                            <i class="fas fa-comments"></i> {{ $litige->messages->count() }} message(s)
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($litige->user)
                                        {{ $litige->user->nom }} {{ $litige->user->prenoms }}
                                        <br><small class="text-muted"><i class="fas fa-user-check"></i> Compte créé</small>
                                    @elseif($litige->reservation)
                                        {{ $litige->reservation->nom }} {{ $litige->reservation->prenoms }}
                                    @else
                                        Client inconnu
                                    @endif
                                </td>
                                <td>
                                    @if($litige->reservation)
                                        <a href="{{ route('admin.reservations.index', ['objet_id' => $litige->reservation->objet_id]) }}" class="text-primary">
                                            #{{ $litige->reservation->id }}
                                        </a>
                                        <br><small class="text-muted">{{ $litige->reservation->objet->nom ?? '' }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-priorite badge-{{ $litige->priorite }}">
                                        @if($litige->priorite == 'urgente')
                                            <i class="fas fa-exclamation"></i> Urgente
                                        @elseif($litige->priorite == 'haute')
                                            <i class="fas fa-arrow-up"></i> Haute
                                        @elseif($litige->priorite == 'moyenne')
                                            <i class="fas fa-minus"></i> Moyenne
                                        @else
                                            <i class="fas fa-arrow-down"></i> Basse
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-statut badge-{{ $litige->statut }}">
                                        @if($litige->statut == 'ouvert')
                                            <i class="fas fa-folder-open"></i> Ouvert
                                        @elseif($litige->statut == 'en_cours')
                                            <i class="fas fa-spinner"></i> En cours
                                        @elseif($litige->statut == 'resolu')
                                            <i class="fas fa-check-circle"></i> Résolu
                                        @else
                                            <i class="fas fa-lock"></i> Fermé
                                        @endif
                                    </span>
                                </td>
                                <td>{{ $litige->date_ouverture->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.litiges.show', $litige) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $litiges->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-check-circle fa-3x text-gray-300 mb-3"></i>
                <p class="text-gray-500">Aucun litige trouvé.</p>
            </div>
        @endif
    </div>
</div>

@include('admin.layouts.footer')

