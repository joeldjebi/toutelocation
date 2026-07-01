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
    .star-rating {
        color: #f6c23e;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-star"></i> Avis</h1>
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
                        <i class="fas fa-star fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approuvés</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['approuves'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">En attente</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['en_attente'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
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
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Note moyenne</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['note_moyenne'], 1) }}/5</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-star-half-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des avis</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('super-admin.avis.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par commentaire, utilisateur, objet..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="note" class="form-control">
                        <option value="">Toutes les notes</option>
                        <option value="5" {{ request('note') == '5' ? 'selected' : '' }}>5 étoiles</option>
                        <option value="4" {{ request('note') == '4' ? 'selected' : '' }}>4 étoiles</option>
                        <option value="3" {{ request('note') == '3' ? 'selected' : '' }}>3 étoiles</option>
                        <option value="2" {{ request('note') == '2' ? 'selected' : '' }}>2 étoiles</option>
                        <option value="1" {{ request('note') == '1' ? 'selected' : '' }}>1 étoile</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="approuve" class="form-control">
                        <option value="">Tous</option>
                        <option value="1" {{ request('approuve') == '1' ? 'selected' : '' }}>Approuvés</option>
                        <option value="0" {{ request('approuve') == '0' ? 'selected' : '' }}>En attente</option>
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
                        <th>Objet</th>
                        <th>Client</th>
                        <th>Note</th>
                        <th>Commentaire</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($avis as $avi)
                    <tr>
                        <td>{{ $avi->id }}</td>
                        <td>{{ $avi->objet->nom }}</td>
                        <td>{{ $avi->user->prenoms ?? '' }} {{ $avi->user->nom ?? '' }}</td>
                        <td>
                            <div class="star-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= $avi->note ? '' : '-o' }}"></i>
                                @endfor
                            </div>
                        </td>
                        <td>{{ Str::limit($avi->commentaire, 50) }}</td>
                        <td>
                            @if($avi->approuve)
                                <span class="badge badge-success">Approuvé</span>
                            @else
                                <span class="badge badge-warning">En attente</span>
                            @endif
                        </td>
                        <td>{{ $avi->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('super-admin.avis.show', $avi) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Aucun avis trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($avis->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Affichage de {{ $avis->firstItem() }} à {{ $avis->lastItem() }} sur {{ $avis->total() }} avis
            </div>
            <div>
                {{ $avis->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
