@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-globe"></i> Détails du pays</h1>
    <div>
        <a href="{{ route('super-admin.pays.edit', $pays) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Modifier
        </a>
        @if($pays->villes()->count() == 0)
            <form action="{{ route('super-admin.pays.destroy', $pays) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce pays ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </form>
        @else
            <button type="button" class="btn btn-danger" disabled title="Ce pays ne peut pas être supprimé car il est utilisé par {{ $pays->villes()->count() }} ville(s)">
                <i class="fas fa-trash"></i> Supprimer
            </button>
        @endif
        <a href="{{ route('super-admin.pays.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <h4>{{ $pays->nom }}</h4>
                @if($pays->code)
                    <p><strong>Code ISO :</strong> <span class="badge badge-info">{{ $pays->code }}</span></p>
                @endif
            </div>
        </div>

        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
            </div>
            <div class="card-body">
                <p><strong>Total villes :</strong> {{ $stats['total_villes'] }}</p>
                <p><strong>Total communes :</strong> {{ $stats['total_communes'] }}</p>
                <p><strong>Total objets :</strong> {{ $stats['total_objets'] }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Villes de ce pays</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Communes</th>
                                <th>Objets</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pays->villes->take(20) as $ville)
                            <tr>
                                <td>{{ $ville->nom }}</td>
                                <td><span class="badge badge-info">{{ $ville->communes->count() }}</span></td>
                                <td><span class="badge badge-secondary">{{ $ville->objets->count() }}</span></td>
                                <td>
                                    <a href="{{ route('super-admin.villes.show', $ville) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Aucune ville dans ce pays</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
