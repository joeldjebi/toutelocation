@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user-shield"></i> Détails du super admin</h1>
    <div>
        @if($superAdmin->is_proprietaire && $superAdmin->id !== auth('super_admin')->id())
            <button type="button" class="btn btn-warning" disabled title="Le propriétaire ne peut être modifié que par lui-même">
                <i class="fas fa-edit"></i> Modifier
            </button>
        @else
            <a href="{{ route('super-admin.super-admins.edit', $superAdmin) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Modifier
            </a>
        @endif
        @if($superAdmin->is_proprietaire)
            <button type="button" class="btn btn-danger" disabled title="Le propriétaire ne peut pas être supprimé">
                <i class="fas fa-trash"></i> Supprimer
            </button>
        @elseif($superAdmin->id === auth('super_admin')->id())
            <button type="button" class="btn btn-danger" disabled title="Vous ne pouvez pas supprimer votre propre compte">
                <i class="fas fa-trash"></i> Supprimer
            </button>
        @else
            <form action="{{ route('super-admin.super-admins.destroy', $superAdmin) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce super admin ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </form>
        @endif
        <a href="{{ route('super-admin.super-admins.index') }}" class="btn btn-secondary">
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
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations personnelles</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Nom :</strong></p>
                        <p class="h5">{{ $superAdmin->nom }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Prénom(s) :</strong></p>
                        <p class="h5">{{ $superAdmin->prenoms }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Email :</strong></p>
                        <p>{{ $superAdmin->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Rôle :</strong></p>
                        <p>
                            @if($superAdmin->is_proprietaire)
                                <span class="badge badge-danger badge-lg">
                                    <i class="fas fa-crown"></i> Propriétaire
                                </span>
                            @elseif($superAdmin->role == 'super_admin')
                                <span class="badge badge-danger badge-lg">Super Admin</span>
                            @elseif($superAdmin->role == 'moderateur')
                                <span class="badge badge-warning badge-lg">Modérateur</span>
                            @elseif($superAdmin->role == 'auditeur')
                                <span class="badge badge-info badge-lg">Auditeur</span>
                            @else
                                <span class="badge badge-secondary badge-lg">{{ ucfirst($superAdmin->role) }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Date de création :</strong></p>
                        <p>{{ $superAdmin->created_at->format('d/m/Y à H:i:s') }}</p>
                    </div>
                </div>

                @if($superAdmin->updated_at != $superAdmin->created_at)
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Dernière modification :</strong></p>
                        <p>{{ $superAdmin->updated_at->format('d/m/Y à H:i:s') }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
            </div>
            <div class="card-body">
                @if($superAdmin->is_proprietaire && $superAdmin->id !== auth('super_admin')->id())
                    <button type="button" class="btn btn-warning btn-block mb-2" disabled title="Le propriétaire ne peut être modifié que par lui-même">
                        <i class="fas fa-edit"></i> Modifier
                    </button>
                @else
                    <a href="{{ route('super-admin.super-admins.edit', $superAdmin) }}" class="btn btn-warning btn-block mb-2">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                @endif
                @if($superAdmin->is_proprietaire)
                    <button type="button" class="btn btn-danger btn-block" disabled>
                        <i class="fas fa-trash"></i> Supprimer (impossible)
                    </button>
                    <small class="text-muted d-block mt-2">Le propriétaire ne peut pas être supprimé.</small>
                @elseif($superAdmin->id === auth('super_admin')->id())
                    <button type="button" class="btn btn-danger btn-block" disabled>
                        <i class="fas fa-trash"></i> Supprimer (impossible)
                    </button>
                    <small class="text-muted d-block mt-2">Vous ne pouvez pas supprimer votre propre compte.</small>
                @else
                    <form action="{{ route('super-admin.super-admins.destroy', $superAdmin) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce super admin ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
