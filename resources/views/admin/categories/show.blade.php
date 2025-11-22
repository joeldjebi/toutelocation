@include('admin.layouts.header')

<h1 class="h3 mb-4 text-gray-800">Détails de la catégorie</h1>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Nom :</strong></div>
                    <div class="col-sm-8">{{ $category->nom }}</div>
                </div>
                @if($category->description)
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Description :</strong></div>
                    <div class="col-sm-8">{{ $category->description }}</div>
                </div>
                @endif
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Nombre d'objets :</strong></div>
                    <div class="col-sm-8">
                        <span class="badge badge-info">{{ $category->objets()->count() }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4"><strong>Date de création :</strong></div>
                    <div class="col-sm-8">{{ $category->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>

        @if($category->objets()->count() > 0)
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Objets de cette catégorie</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prix location</th>
                                <th>Disponible</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($category->objets as $objet)
                                <tr>
                                    <td>{{ $objet->nom }}</td>
                                    <td>{{ number_format($objet->prix_location, 0) }} XOF</td>
                                    <td>
                                        @if($objet->disponible)
                                            <span class="badge badge-success">Oui</span>
                                        @else
                                            <span class="badge badge-danger">Non</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.objets.show', $objet) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Les catégories sont partagées et ne peuvent pas être modifiées.
                </div>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-block">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>

@include('admin.layouts.footer')

