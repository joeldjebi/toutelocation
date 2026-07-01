@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-city"></i> Détails de la ville</h1>
    <div>
        <a href="{{ route('super-admin.villes.edit', $ville) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Modifier
        </a>
        @if($ville->objets()->count() == 0 && $ville->communes()->count() == 0)
            <form action="{{ route('super-admin.villes.destroy', $ville) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette ville ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </form>
        @else
            <button type="button" class="btn btn-danger" disabled title="Cette ville ne peut pas être supprimée car elle est utilisée">
                <i class="fas fa-trash"></i> Supprimer
            </button>
        @endif
        <a href="{{ route('super-admin.villes.index') }}" class="btn btn-secondary">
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
                <h4>{{ $ville->nom }}</h4>
                @if($ville->pays)
                    <p><strong>Pays :</strong> <span class="badge badge-primary">{{ $ville->pays->nom }}</span></p>
                @else
                    <p><strong>Pays :</strong> <span class="text-muted">Non défini</span></p>
                @endif
            </div>
        </div>

        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
            </div>
            <div class="card-body">
                <p><strong>Total communes :</strong> {{ $stats['total_communes'] }}</p>
                <p><strong>Total objets :</strong> {{ $stats['total_objets'] }}</p>
                @if($stats['total_objets'] > 0 || $stats['total_communes'] > 0)
                    <div class="alert alert-warning mt-3 mb-0" style="padding: 0.5rem;">
                        <small><i class="fas fa-exclamation-triangle"></i> Cette ville ne peut pas être supprimée car elle contient des communes ou des objets.</small>
                    </div>
                @else
                    <div class="alert alert-success mt-3 mb-0" style="padding: 0.5rem;">
                        <small><i class="fas fa-check-circle"></i> Cette ville peut être supprimée.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Communes de cette ville</h6>
                <a href="{{ route('super-admin.communes.create') }}?ville_id={{ $ville->id }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Ajouter une commune
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Objets</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ville->communes->take(20) as $commune)
                            <tr>
                                <td>{{ $commune->nom }}</td>
                                <td><span class="badge badge-info">{{ $commune->objets()->count() }}</span></td>
                                <td>
                                    <a href="{{ route('super-admin.communes.show', $commune->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">Aucune commune dans cette ville</td>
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
