@include('admin.layouts.header')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-file-invoice"></i> Créer une facture
        </h1>
        <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de la facture</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.factures.store') }}" method="POST" id="factureForm">
                        @csrf
                        <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">

                        <div class="form-group">
                            <label for="date_facture">Date de la facture <span class="text-danger">*</span></label>
                            <input type="date" 
                                   name="date_facture" 
                                   id="date_facture" 
                                   class="form-control @error('date_facture') is-invalid @enderror" 
                                   value="{{ old('date_facture', date('Y-m-d')) }}" 
                                   required>
                            @error('date_facture')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <h5 class="mb-3">Détails de la location</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nombre de jours</label>
                                    <input type="text" class="form-control" value="{{ $jours }} jour(s)" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Prix unitaire</label>
                                    <input type="text" class="form-control" value="{{ number_format($reservation->objet->prix_location, 0) }} XOF/jour" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="montant_location">Montant location (XOF) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   name="montant_location" 
                                   id="montant_location" 
                                   class="form-control @error('montant_location') is-invalid @enderror" 
                                   value="{{ old('montant_location', $montantLocation) }}" 
                                   step="0.01" 
                                   min="0" 
                                   required>
                            @error('montant_location')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="montant_caution">Montant caution (XOF)</label>
                            <input type="number" 
                                   name="montant_caution" 
                                   id="montant_caution" 
                                   class="form-control @error('montant_caution') is-invalid @enderror" 
                                   value="{{ old('montant_caution', $montantCaution) }}" 
                                   step="0.01" 
                                   min="0">
                            @error('montant_caution')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <h5 class="mb-3">TVA (optionnel)</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tva">Taux de TVA (%)</label>
                                    <input type="number" 
                                           name="tva" 
                                           id="tva" 
                                           class="form-control @error('tva') is-invalid @enderror" 
                                           value="{{ old('tva', $tva) }}" 
                                           step="0.01" 
                                           min="0" 
                                           max="100"
                                           onchange="calculateTva()">
                                    @error('tva')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="montant_tva">Montant TVA (XOF)</label>
                                    <input type="number" 
                                           name="montant_tva" 
                                           id="montant_tva" 
                                           class="form-control @error('montant_tva') is-invalid @enderror" 
                                           value="{{ old('montant_tva', $montantTva) }}" 
                                           step="0.01" 
                                           min="0"
                                           readonly>
                                    @error('montant_tva')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="form-group">
                            <label for="montant_total">Montant total (XOF) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   name="montant_total" 
                                   id="montant_total" 
                                   class="form-control @error('montant_total') is-invalid @enderror" 
                                   value="{{ old('montant_total', $montantTotal) }}" 
                                   step="0.01" 
                                   min="0" 
                                   required
                                   readonly>
                            @error('montant_total')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes (optionnel)</label>
                            <textarea name="notes" 
                                      id="notes" 
                                      class="form-control @error('notes') is-invalid @enderror" 
                                      rows="3"
                                      maxlength="1000">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Créer la facture
                            </button>
                            <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de la réservation</h6>
                </div>
                <div class="card-body">
                    <h5>{{ $reservation->objet->nom }}</h5>
                    @if($reservation->objet->categorie)
                        <p class="text-muted mb-2">{{ $reservation->objet->categorie->nom }}</p>
                    @endif

                    <hr>

                    <p><strong>Client :</strong><br>
                        @if($reservation->user)
                            {{ $reservation->user->nom }} {{ $reservation->user->prenoms }}
                        @else
                            {{ $reservation->nom }} {{ $reservation->prenoms }}
                        @endif
                    </p>
                    <p><strong>Email :</strong><br>{{ $reservation->email }}</p>
                    <p><strong>Téléphone :</strong><br>{{ $reservation->telephone }}</p>

                    <hr>

                    <p><strong>Période :</strong><br>
                        {{ $reservation->date_debut->format('d/m/Y') }} - {{ $reservation->date_fin->format('d/m/Y') }}
                    </p>
                    <p><strong>Durée :</strong> {{ $jours }} jour(s)</p>
                    <p><strong>Statut :</strong> 
                        <span class="badge badge-{{ $reservation->statut == 'confirmee' ? 'success' : 'warning' }}">
                            {{ $reservation->statut == 'confirmee' ? 'Confirmée' : 'En attente' }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function calculateTva() {
        const montantLocation = parseFloat(document.getElementById('montant_location').value) || 0;
        const montantCaution = parseFloat(document.getElementById('montant_caution').value) || 0;
        const tauxTva = parseFloat(document.getElementById('tva').value) || 0;

        const montantHorsTva = montantLocation + montantCaution;
        const montantTva = (montantHorsTva * tauxTva) / 100;
        const montantTotal = montantHorsTva + montantTva;

        document.getElementById('montant_tva').value = montantTva.toFixed(2);
        document.getElementById('montant_total').value = montantTotal.toFixed(2);
    }

    // Recalculer lors du changement des montants
    document.getElementById('montant_location').addEventListener('input', calculateTva);
    document.getElementById('montant_caution').addEventListener('input', calculateTva);
</script>
@endpush

@include('admin.layouts.footer')

