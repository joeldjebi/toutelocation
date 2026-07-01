@include('admin.layouts.header')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-exclamation-triangle"></i> Ouvrir un litige</h1>
        <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Réservation :</strong> #{{ $reservation->id }}</p>
                    <p class="mb-1"><strong>Objet :</strong> {{ $reservation->objet->nom ?? '—' }}</p>
                    <p class="mb-1"><strong>Client :</strong> {{ $reservation->user->name ?? ($reservation->nom . ' ' . $reservation->prenoms) }}</p>
                    <p class="mb-0"><strong>Clôturée le :</strong> {{ optional($reservation->cloturee_at)->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Créer le litige</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.litiges.store') }}">
                        @csrf
                        <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">

                        <div class="form-group">
                            <label>Sujet *</label>
                            <input type="text" name="sujet" class="form-control" value="{{ old('sujet', 'Objet non confirmé reçu après clôture') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Priorité *</label>
                            <select name="priorite" class="form-control" required>
                                @php $p = old('priorite', 'moyenne'); @endphp
                                <option value="basse" {{ $p === 'basse' ? 'selected' : '' }}>Basse</option>
                                <option value="moyenne" {{ $p === 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                                <option value="haute" {{ $p === 'haute' ? 'selected' : '' }}>Haute</option>
                                <option value="urgente" {{ $p === 'urgente' ? 'selected' : '' }}>Urgente</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Description *</label>
                            <textarea name="description" class="form-control" rows="5" required>{{ old('description', "Le client a clôturé la location, mais la réception de l'objet n'a pas été confirmée par le propriétaire. Merci de vérifier et de revenir vers le client.") }}</textarea>
                            <small class="text-muted">Ce message sera enregistré comme message initial du litige.</small>
                        </div>

                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-plus-circle"></i> Ouvrir le litige
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.layouts.footer')

