@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tags"></i> Détails de la catégorie</h1>
    <div>
        <a href="{{ route('super-admin.categories.edit', $category) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Modifier
        </a>
        @if($category->objets()->count() == 0)
            <form action="{{ route('super-admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </form>
        @else
            <button type="button" class="btn btn-danger" disabled title="Cette catégorie ne peut pas être supprimée car elle est utilisée par {{ $category->objets()->count() }} objet(s)">
                <i class="fas fa-trash"></i> Supprimer
            </button>
        @endif
        <a href="{{ route('super-admin.categories.index') }}" class="btn btn-secondary">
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
                @if($category->image)
                    <div class="text-center mb-3">
                        <img src="{{ asset($category->image) }}" alt="{{ $category->nom }}" 
                             class="img-fluid rounded" style="max-width: 100%; max-height: 300px; object-fit: cover;">
                    </div>
                @endif
                <h4>{{ $category->nom }}</h4>
                <p><strong>Description :</strong></p>
                <p>{{ $category->description ?? 'Aucune description' }}</p>
            </div>
        </div>

        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
            </div>
            <div class="card-body">
                <p><strong>Total objets :</strong> {{ $stats['total_objets'] }}</p>
                <p><strong>Objets disponibles :</strong> {{ $stats['objets_disponibles'] }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Objets de cette catégorie</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Loueur</th>
                                <th>Prix</th>
                                <th>Disponibilité</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($category->objets->take(20) as $objet)
                            <tr>
                                <td>{{ $objet->nom }}</td>
                                <td>{{ $objet->admin->nom_structure }}</td>
                                <td>{{ number_format($objet->prix_location, 0) }} XOF</td>
                                <td>
                                    @if($objet->disponible)
                                        <span class="badge badge-success">Disponible</span>
                                    @else
                                        <span class="badge badge-secondary">Indisponible</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Aucun objet dans cette catégorie</td>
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
