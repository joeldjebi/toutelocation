@extends('public.layouts.app')

@section('title', 'Facture ' . $facture->numero_facture)

@include('public.proprietaire.styles')
@push('styles')
<style>
    .info-row { display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #eee; }
    .info-label { color: #6b7280; } .info-value { font-weight: 500; }
    .badge-statut { padding: 0.35rem 0.75rem; }
    .badge-en_attente { background: #fef3c7; color: #92400e; }
    .badge-payee { background: #d1fae5; color: #065f46; }
    .badge-annulee { background: #fee2e2; color: #991b1b; }
    .badge-rembourse { background: #e5e7eb; color: #374151; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <h1 class="h4 mb-4"><i class="fas fa-file-invoice"></i> Facture {{ $facture->numero_facture }}</h1>
            <p class="mb-4"><a href="{{ route('public.user.proprietaire.factures.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Retour</a></p>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif

            <div class="row">
                <div class="col-lg-8">
                    <div class="proprio-section mb-4">
                        <div class="proprio-section-header d-flex justify-content-between align-items-center">
                            <h2 class="mb-0">Détails</h2>
                            <span class="badge-statut badge-{{ $facture->statut }}">{{ $facture->statut }}</span>
                        </div>
                        <div class="p-4">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h6>Client</h6>
                                    <p class="mb-1">@if($facture->reservation->user){{ $facture->reservation->user->nom }} {{ $facture->reservation->user->prenoms }}@else{{ $facture->reservation->nom }} {{ $facture->reservation->prenoms }}@endif</p>
                                    <p class="mb-1 small text-muted">{{ $facture->reservation->email }}</p>
                                    <p class="mb-0 small">{{ $facture->reservation->telephone }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Facture</h6>
                                    <p class="mb-1">Date : {{ $facture->date_facture->format('d/m/Y') }}</p>
                                    @if($facture->date_paiement)<p class="mb-1">Payée le : {{ $facture->date_paiement->format('d/m/Y') }}</p>@endif
                                    @if($facture->mode_paiement)<p class="mb-0">Mode : {{ $facture->mode_paiement }}</p>@endif
                                </div>
                            </div>
                            <hr>
                            <div class="info-row"><span class="info-label">Objet</span><span class="info-value">{{ $facture->reservation->objet->nom }}</span></div>
                            <div class="info-row"><span class="info-label">Période</span><span class="info-value">{{ $facture->reservation->date_debut->format('d/m/Y') }} - {{ $facture->reservation->date_fin->format('d/m/Y') }}</span></div>
                            <div class="info-row"><span class="info-label">Montant location</span><span class="info-value">{{ number_format($facture->montant_location, 0) }} FCFA</span></div>
                            @if($facture->montant_caution > 0)<div class="info-row"><span class="info-label">Caution</span><span class="info-value">{{ number_format($facture->montant_caution, 0) }} FCFA</span></div>@endif
                            @if($facture->tva > 0)<div class="info-row"><span class="info-label">TVA ({{ $facture->tva }}%)</span><span class="info-value">{{ number_format($facture->montant_tva, 0) }} FCFA</span></div>@endif
                            <div class="info-row pt-3"><span class="info-label fw-bold">Total</span><span class="info-value fw-bold text-primary">{{ number_format($facture->montant_total, 0) }} FCFA</span></div>
                            @if($facture->notes)<p class="mt-3 small text-muted">{{ $facture->notes }}</p>@endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="proprio-section mb-4">
                        <div class="proprio-section-header"><h2 class="mb-0">Statut</h2></div>
                        <div class="p-4">
                            <form action="{{ route('public.user.proprietaire.factures.updateStatut', $facture) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="mb-3">
                                    <label class="form-label">Statut</label>
                                    <select name="statut" id="statut" class="form-select form-select-sm" onchange="toggleDatePaiement()">
                                        <option value="en_attente" {{ $facture->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                        <option value="payee" {{ $facture->statut == 'payee' ? 'selected' : '' }}>Payée</option>
                                        <option value="annulee" {{ $facture->statut == 'annulee' ? 'selected' : '' }}>Annulée</option>
                                        <option value="rembourse" {{ $facture->statut == 'rembourse' ? 'selected' : '' }}>Remboursée</option>
                                    </select>
                                </div>
                                <div class="mb-3" id="datePaiementGroup" style="display:{{ $facture->statut == 'payee' ? 'block' : 'none' }};">
                                    <label class="form-label">Date paiement</label>
                                    <input type="date" name="date_paiement" class="form-control form-control-sm" value="{{ $facture->date_paiement ? $facture->date_paiement->format('Y-m-d') : date('Y-m-d') }}">
                                </div>
                                <div class="mb-3" id="modePaiementGroup" style="display:{{ $facture->statut == 'payee' ? 'block' : 'none' }};">
                                    <label class="form-label">Mode</label>
                                    <select name="mode_paiement" class="form-select form-select-sm">
                                        <option value="">—</option>
                                        <option value="especes" {{ $facture->mode_paiement == 'especes' ? 'selected' : '' }}>Espèces</option>
                                        <option value="virement" {{ $facture->mode_paiement == 'virement' ? 'selected' : '' }}>Virement</option>
                                        <option value="carte" {{ $facture->mode_paiement == 'carte' ? 'selected' : '' }}>Carte</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-save"></i> Mettre à jour</button>
                            </form>
                        </div>
                    </div>
                    <div class="proprio-section">
                        <div class="proprio-section-header"><h2 class="mb-0">Actions</h2></div>
                        <div class="p-4">
                            <a href="{{ route('public.user.proprietaire.factures.download', $facture) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100 mb-2"><i class="fas fa-download"></i> Télécharger / Imprimer</a>
                            <a href="{{ route('public.user.proprietaire.objets.show', $facture->reservation->objet) }}" class="btn btn-outline-secondary btn-sm w-100"><i class="fas fa-box"></i> Voir l'objet</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@push('scripts')
<script>
function toggleDatePaiement() {
    var s = document.getElementById('statut').value;
    document.getElementById('datePaiementGroup').style.display = s === 'payee' ? 'block' : 'none';
    document.getElementById('modePaiementGroup').style.display = s === 'payee' ? 'block' : 'none';
}
</script>
@endpush
@endsection
