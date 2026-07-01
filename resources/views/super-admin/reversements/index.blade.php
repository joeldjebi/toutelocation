@include('super-admin.layouts.header')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-exchange-alt"></i> Reversements (virements)
        </h1>
        <a href="{{ route('super-admin.dashboard') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Retour au dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total virements</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_count'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Montant total</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_montant'], 0, ',', ' ') }} XOF</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Location</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['location_count'] }} ({{ number_format($stats['location_montant'], 0) }} XOF)</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Caution</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['caution_count'] }} ({{ number_format($stats['caution_montant'], 0) }} XOF)</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste --}}
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history"></i> Historique (tous loueurs)</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('super-admin.reversements.index') }}" class="mb-3">
                <div class="form-row">
                    <div class="col-md-4 mb-2">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control form-control-sm"
                               placeholder="Recherche (loueur, objet, numéro, ID Jeko...)">
                    </div>
                    <div class="col-md-2 mb-2">
                        <select name="type" class="form-control form-control-sm">
                            <option value="">Type</option>
                            <option value="location" {{ request('type') === 'location' ? 'selected' : '' }}>Location</option>
                            <option value="caution" {{ request('type') === 'caution' ? 'selected' : '' }}>Caution</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <select name="operateur" class="form-control form-control-sm">
                            <option value="">Opérateur</option>
                            @foreach(($operateurs ?? collect()) as $op)
                                <option value="{{ $op }}" {{ request('operateur') === $op ? 'selected' : '' }}>{{ $op }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <select name="status" class="form-control form-control-sm">
                            <option value="">Statut Jeko</option>
                            @foreach(['success' => 'Success', 'pending' => 'Pending', 'failed' => 'Failed', 'error' => 'Error', 'cancelled' => 'Cancelled'] as $k => $label)
                                <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2 text-right">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-search"></i> Filtrer
                        </button>
                        @if(request()->query())
                            <a href="{{ route('super-admin.reversements.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-times"></i> Reset
                            </a>
                        @endif
                    </div>
                </div>
                <div class="form-row mt-2">
                    <div class="col-md-2 mb-2">
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm" placeholder="Du">
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm" placeholder="Au">
                    </div>
                    <div class="col-md-8 mb-2 text-muted small d-flex align-items-center">
                        Pagination : <strong class="ml-1">10</strong> par page
                    </div>
                </div>
            </form>

            @if($reversements->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>ID Jeko (transfert)</th>
                                <th>Statut</th>
                                <th>Résa</th>
                                <th>Loueur</th>
                                <th>Objet</th>
                                <th>Type</th>
                                <th>Numéro</th>
                                <th>Opérateur</th>
                                <th>Montant</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reversements as $op)
                                @php
                                    $idJeko = $op->jeko_transfer_id ?? $op->jeko_response['id'] ?? null;
                                    $statutJeko = $op->jeko_response['status'] ?? ($op->jeko_response['transaction']['status'] ?? null);
                                @endphp
                                <tr>
                                    <td>{{ $op->created_at->format('d/m/Y H:i') }}</td>
                                    <td title="ID enregistré du transfert (GET transfers/{id})">
                                        @if($idJeko)
                                            <code class="small text-break">{{ $idJeko }}</code>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($statutJeko)
                                            @if(in_array(strtolower($statutJeko), ['success', 'completed', 'paid']))
                                                <span class="badge badge-success">{{ $statutJeko }}</span>
                                            @elseif(in_array(strtolower($statutJeko), ['pending', 'processing']))
                                                <span class="badge badge-warning">{{ $statutJeko }}</span>
                                            @else
                                                <span class="badge badge-danger">{{ $statutJeko }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>#{{ $op->reservation_id }}</td>
                                    <td>{{ $op->reservation?->objet?->admin?->nom_structure ?? '—' }}</td>
                                    <td>{{ $op->reservation?->objet?->nom ?? '—' }}</td>
                                    <td>
                                        @if($op->type === 'location')
                                            <span class="badge badge-success">Location</span>
                                        @else
                                            <span class="badge badge-info">Caution</span>
                                        @endif
                                    </td>
                                    <td>{{ $op->numero }}</td>
                                    <td>{{ $op->operateur }}</td>
                                    <td>{{ number_format($op->montant, 0, ',', ' ') }} XOF</td>
                                    <td>
                                        @if($idJeko)
                                            <form action="{{ route('super-admin.reversements.check-status', $op) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Vérifier le statut du transfert auprès de Jeko (GET transfers/{id})">
                                                    <i class="fas fa-sync-alt"></i> Vérifier le statut
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $reversements->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            @else
                <p class="text-center text-muted mb-0">Aucun reversement enregistré.</p>
            @endif
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
