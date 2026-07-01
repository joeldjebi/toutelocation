@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-money-bill-wave"></i> Moyens de paiement
    </h1>
    <span class="badge badge-primary">{{ $operators->count() }} opérateur(s)</span>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul style="margin:0;padding-left:1.5rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Libellé</th>
                        <th>Actif</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($operators as $op)
                    <tr>
                        <td><code>{{ $op->code }}</code></td>
                        <td style="min-width: 220px;">
                            <form method="POST" action="{{ route('super-admin.payment-operateurs.update', $op) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="code" value="{{ $op->code }}">
                                <input
                                    type="text"
                                    name="libelle"
                                    class="form-control form-control-sm @error('libelle') is-invalid @enderror"
                                    value="{{ old('libelle', $op->libelle) }}"
                                    required
                                >
                        </td>
                        <td style="width: 140px;">
                            <input type="hidden" name="actif" value="0">
                            <div class="custom-control custom-switch">
                                <input
                                    type="checkbox"
                                    class="custom-control-input"
                                    id="actif_{{ $op->id }}"
                                    name="actif"
                                    value="1"
                                    {{ $op->actif ? 'checked' : '' }}
                                >
                                <label class="custom-control-label" for="actif_{{ $op->id }}">{{ $op->actif ? 'Oui' : 'Non' }}</label>
                            </div>
                        </td>
                        <td style="width: 120px;">
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')

