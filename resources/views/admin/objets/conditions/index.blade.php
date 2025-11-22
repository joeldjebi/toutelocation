@include('admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Conditions de location</h1>
        <p class="text-muted mb-0">Objet : <strong>{{ $objet->nom }}</strong></p>
    </div>
    <div>
        <a href="{{ route('admin.objets.show', $objet) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à l'objet
        </a>
        <a href="{{ route('admin.objets.conditions.create', $objet) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une condition
        </a>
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

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des conditions</h6>
    </div>
    <div class="card-body">
        @if($conditions->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 50px;">Ordre</th>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($conditions as $condition)
                            <tr>
                                <td class="text-center">
                                    <span class="badge badge-info">{{ $condition->ordre }}</span>
                                </td>
                                <td><strong>{{ $condition->titre }}</strong></td>
                                <td>{{ $condition->description ?? '-' }}</td>
                                <td>
                                    @if($condition->obligatoire)
                                        <span class="badge badge-danger">Obligatoire</span>
                                    @else
                                        <span class="badge badge-warning">Optionnel</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.objets.conditions.edit', [$objet, $condition]) }}" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.objets.conditions.destroy', [$objet, $condition]) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette condition ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <p class="text-muted">Aucune condition définie pour cet objet</p>
                <a href="{{ route('admin.objets.conditions.create', $objet) }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Ajouter une condition
                </a>
            </div>
        @endif
    </div>
</div>

@include('admin.layouts.footer')

