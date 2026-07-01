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
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user-shield"></i> Super Admins</h1>
    @if(auth('super_admin')->user()->role === 'super_admin' || auth('super_admin')->user()->is_proprietaire)
        <a href="{{ route('super-admin.super-admins.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouveau super admin
        </a>
    @endif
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
        <h6 class="m-0 font-weight-bold text-primary">Liste des super admins</h6>
        <span class="badge badge-primary">{{ $superAdmins->total() }} super admin(s)</span>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('super-admin.super-admins.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par nom, prénom ou email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="sort_by" class="form-control">
                        <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date de création</option>
                        <option value="nom" {{ request('sort_by') == 'nom' ? 'selected' : '' }}>Nom</option>
                        <option value="email" {{ request('sort_by') == 'email' ? 'selected' : '' }}>Email</option>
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
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($superAdmins as $superAdmin)
                    <tr>
                        <td>{{ $superAdmin->id }}</td>
                        <td><strong>{{ $superAdmin->nom }}</strong></td>
                        <td>{{ $superAdmin->prenoms }}</td>
                        <td>{{ $superAdmin->email }}</td>
                        <td>
                            @php
                                $role = $superAdmin->role ?? 'moderateur';
                            @endphp
                            @if($superAdmin->is_proprietaire)
                                <span class="badge badge-danger">
                                    <i class="fas fa-crown"></i> Propriétaire
                                </span>
                            @elseif($role == 'super_admin')
                                <span class="badge badge-danger">Super Admin</span>
                            @elseif($role == 'moderateur')
                                <span class="badge badge-warning">Modérateur</span>
                            @elseif($role == 'auditeur')
                                <span class="badge badge-info">Auditeur</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($role) }}</span>
                            @endif
                        </td>
                        <td>{{ $superAdmin->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('super-admin.super-admins.show', $superAdmin->id) }}" class="btn btn-sm btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($superAdmin->is_proprietaire && $superAdmin->id !== auth('super_admin')->id())
                                    <button type="button" class="btn btn-sm btn-warning" disabled title="Le propriétaire ne peut être modifié que par lui-même">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                @else
                                    <a href="{{ route('super-admin.super-admins.edit', $superAdmin->id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                                @if($superAdmin->is_proprietaire)
                                    <button type="button" class="btn btn-sm btn-danger" disabled title="Le propriétaire ne peut pas être supprimé">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @elseif($superAdmin->id === auth('super_admin')->id())
                                    <button type="button" class="btn btn-sm btn-danger" disabled title="Vous ne pouvez pas supprimer votre propre compte">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @else
                                    <form action="{{ route('super-admin.super-admins.destroy', $superAdmin->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce super admin ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Aucun super admin trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($superAdmins->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Affichage de {{ $superAdmins->firstItem() }} à {{ $superAdmins->lastItem() }} sur {{ $superAdmins->total() }} super admins
            </div>
            <div>
                {{ $superAdmins->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@include('super-admin.layouts.footer')
