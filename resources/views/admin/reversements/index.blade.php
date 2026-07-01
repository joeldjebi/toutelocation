@include('admin.layouts.header')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-exchange-alt"></i> Reversements (virements)
        </h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Retour au dashboard
        </a>
    </div>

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
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history"></i> Historique</h6>
        </div>
        <div class="card-body">
            @if($reversements->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Résa</th>
                                <th>Objet</th>
                                <th>Type</th>
                                <th>Numéro</th>
                                <th>Opérateur</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reversements as $op)
                                <tr>
                                    <td>{{ $op->created_at->format('d/m/Y H:i') }}</td>
                                    <td>#{{ $op->reservation_id }}</td>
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $reversements->links('pagination::bootstrap-4') }}
                </div>
            @else
                <p class="text-center text-muted mb-0">Aucun reversement enregistré.</p>
            @endif
        </div>
    </div>
</div>

@include('admin.layouts.footer')
