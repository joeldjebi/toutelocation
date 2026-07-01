@extends('public.layouts.app')

@section('title', 'Créer une facture')

@include('public.proprietaire.styles')

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <h1 class="h4 mb-4"><i class="fas fa-file-invoice"></i> Créer une facture</h1>
            <p class="mb-4"><a href="{{ route('public.user.proprietaire.reservations.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Retour aux demandes</a></p>

            @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <div class="row">
                <div class="col-lg-8">
                    <div class="proprio-section">
                        <div class="proprio-section-header"><h2 class="mb-0">Informations de la facture</h2></div>
                        <div class="p-4">
                            <form action="{{ route('public.user.proprietaire.factures.store') }}" method="POST" id="factureForm">
                                @csrf
                                <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                                <div class="mb-3">
                                    <label for="date_facture" class="form-label">Date de la facture *</label>
                                    <input type="date" name="date_facture" id="date_facture" class="form-control @error('date_facture') is-invalid @enderror" value="{{ old('date_facture', date('Y-m-d')) }}" required>
                                    @error('date_facture')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <hr>
                                <h6 class="mb-3">Détails</h6>
                                <div class="row mb-3">
                                    <div class="col-md-6"><label class="form-label">Jours</label><input type="text" class="form-control" value="{{ $jours }} jour(s)" readonly></div>
                                    <div class="col-md-6"><label class="form-label">Prix/jour</label><input type="text" class="form-control" value="{{ number_format($reservation->objet->prix_location, 0) }} FCFA" readonly></div>
                                </div>
                                <div class="mb-3">
                                    <label for="montant_location" class="form-label">Montant location (FCFA) *</label>
                                    <input type="number" name="montant_location" id="montant_location" class="form-control @error('montant_location') is-invalid @enderror" value="{{ old('montant_location', $montantLocation) }}" step="0.01" min="0" required>
                                    @error('montant_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="montant_caution" class="form-label">Montant caution (FCFA)</label>
                                    <input type="number" name="montant_caution" id="montant_caution" class="form-control @error('montant_caution') is-invalid @enderror" value="{{ old('montant_caution', $montantCaution) }}" step="0.01" min="0">
                                    @error('montant_caution')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="tva" class="form-label">TVA (%)</label>
                                        <input type="number" name="tva" id="tva" class="form-control" value="{{ old('tva', $tva) }}" step="0.01" min="0" max="100" onchange="calculateTva()">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="montant_tva" class="form-label">Montant TVA</label>
                                        <input type="number" name="montant_tva" id="montant_tva" class="form-control" value="{{ old('montant_tva', $montantTva) }}" step="0.01" min="0" readonly>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="montant_total" class="form-label">Montant total (FCFA) *</label>
                                    <input type="number" name="montant_total" id="montant_total" class="form-control @error('montant_total') is-invalid @enderror" value="{{ old('montant_total', $montantTotal) }}" step="0.01" min="0" required readonly>
                                    @error('montant_total')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea name="notes" id="notes" class="form-control" rows="2" maxlength="1000">{{ old('notes') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Créer la facture</button>
                                <a href="{{ route('public.user.proprietaire.reservations.index') }}" class="btn btn-secondary">Annuler</a>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="proprio-section">
                        <div class="proprio-section-header"><h2 class="mb-0">Réservation</h2></div>
                        <div class="p-4">
                            <h6>{{ $reservation->objet->nom }}</h6>
                            @if($reservation->objet->categorie)<p class="text-muted small">{{ $reservation->objet->categorie->nom }}</p>@endif
                            <p class="mb-1"><strong>Client :</strong> @if($reservation->user){{ $reservation->user->nom }} {{ $reservation->user->prenoms }}@else{{ $reservation->nom }} {{ $reservation->prenoms }}@endif</p>
                            <p class="mb-1"><strong>Email :</strong> {{ $reservation->email }}</p>
                            <p class="mb-1"><strong>Période :</strong> {{ $reservation->date_debut->format('d/m/Y') }} - {{ $reservation->date_fin->format('d/m/Y') }}</p>
                            <p class="mb-0"><strong>Durée :</strong> {{ $jours }} jour(s)</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@push('scripts')
<script>
function calculateTva() {
    var loc = parseFloat(document.getElementById('montant_location').value) || 0;
    var caut = parseFloat(document.getElementById('montant_caution').value) || 0;
    var taux = parseFloat(document.getElementById('tva').value) || 0;
    var horsTva = loc + caut;
    var tva = (horsTva * taux) / 100;
    document.getElementById('montant_tva').value = tva.toFixed(2);
    document.getElementById('montant_total').value = (horsTva + tva).toFixed(2);
}
document.getElementById('montant_location').addEventListener('input', calculateTva);
document.getElementById('montant_caution').addEventListener('input', calculateTva);
</script>
@endpush
@endsection
