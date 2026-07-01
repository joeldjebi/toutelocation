@include('admin.layouts.header')

<style>
    .facture-header {
        background: #d71514;
        color: white;
        padding: 2rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }
    .facture-body {
        background: white;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #e2e8f0;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        color: #718096;
        font-weight: 500;
    }
    .info-value {
        color: #2d3748;
        font-weight: 600;
    }
    .total-section {
        background: #f7fafc;
        padding: 1.5rem;
        border-radius: 8px;
        margin-top: 1.5rem;
    }
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-file-invoice"></i> Détails de la facture
        </h1>
        <a href="{{ route('admin.factures.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="facture-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 style="margin: 0; color: white;">FACTURE</h2>
                <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">{{ $facture->numero_facture }}</p>
            </div>
            <div class="col-md-4 text-right">
                <span class="badge-statut badge-{{ $facture->statut }}" style="font-size: 1rem; padding: 0.75rem 1.5rem;">
                    @if($facture->statut == 'en_attente')
                        <i class="fas fa-clock"></i> En attente
                    @elseif($facture->statut == 'payee')
                        <i class="fas fa-check"></i> Payée
                    @elseif($facture->statut == 'annulee')
                        <i class="fas fa-times"></i> Annulée
                    @else
                        <i class="fas fa-undo"></i> Remboursée
                    @endif
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="facture-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 style="color: #2d3748; margin-bottom: 1rem;">Informations du client</h5>
                        <p style="margin: 0.5rem 0;"><strong>Nom :</strong><br>
                            @if($facture->reservation->user)
                                {{ $facture->reservation->user->nom }} {{ $facture->reservation->user->prenoms }}
                            @else
                                {{ $facture->reservation->nom }} {{ $facture->reservation->prenoms }}
                            @endif
                        </p>
                        @if($facture->reservation->admin)
                            <p style="margin: 0.25rem 0; font-size: 0.875rem;"><span class="badge badge-secondary">Loueur (client)</span></p>
                        @endif
                        <p style="margin: 0.5rem 0;"><strong>Email :</strong><br>{{ $facture->reservation->email }}</p>
                        <p style="margin: 0.5rem 0;"><strong>Téléphone :</strong><br>{{ $facture->reservation->telephone }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5 style="color: #2d3748; margin-bottom: 1rem;">Informations de la facture</h5>
                        <p style="margin: 0.5rem 0;"><strong>Date :</strong><br>{{ $facture->date_facture->format('d/m/Y') }}</p>
                        @if($facture->date_paiement)
                            <p style="margin: 0.5rem 0;"><strong>Date de paiement :</strong><br>{{ $facture->date_paiement->format('d/m/Y') }}</p>
                        @endif
                        @if($facture->mode_paiement)
                            <p style="margin: 0.5rem 0;"><strong>Mode de paiement :</strong><br>{{ ucfirst($facture->mode_paiement) }}</p>
                        @endif
                    </div>
                </div>

                <hr>

                <h5 style="color: #2d3748; margin-bottom: 1rem;">Détails de la location</h5>
                <div class="info-row">
                    <span class="info-label">Objet</span>
                    <span class="info-value">{{ $facture->reservation->objet->nom }}</span>
                </div>
                @if($facture->reservation->objet->categorie)
                <div class="info-row">
                    <span class="info-label">Catégorie</span>
                    <span class="info-value">{{ $facture->reservation->objet->categorie->nom }}</span>
                </div>
                @endif
                <div class="info-row">
                    <span class="info-label">Période</span>
                    <span class="info-value">
                        {{ $facture->reservation->date_debut->format('d/m/Y') }} - {{ $facture->reservation->date_fin->format('d/m/Y') }}
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Durée</span>
                    <span class="info-value">{{ $facture->reservation->date_debut->diffInDays($facture->reservation->date_fin) + 1 }} jour(s)</span>
                </div>

                <hr>

                <h5 style="color: #2d3748; margin-bottom: 1rem;">Détails financiers</h5>
                <div class="info-row">
                    <span class="info-label">Montant location</span>
                    <span class="info-value">{{ number_format($facture->montant_location, 0) }} XOF</span>
                </div>
                @if($facture->montant_caution > 0)
                <div class="info-row">
                    <span class="info-label">Caution</span>
                    <span class="info-value">{{ number_format($facture->montant_caution, 0) }} XOF</span>
                </div>
                @endif
                @if($facture->tva > 0)
                <div class="info-row">
                    <span class="info-label">TVA ({{ $facture->tva }}%)</span>
                    <span class="info-value">{{ number_format($facture->montant_tva, 0) }} XOF</span>
                </div>
                @endif

                <div class="total-section">
                    <div class="info-row" style="border-bottom: 2px solid #667eea; padding-bottom: 1rem; margin-bottom: 0.5rem;">
                        <span class="info-label" style="font-size: 1.25rem; color: #2d3748;">Total</span>
                        <span class="info-value" style="font-size: 1.5rem; color: #667eea;">{{ number_format($facture->montant_total, 0) }} XOF</span>
                    </div>
                </div>

                @if($facture->notes)
                <div style="margin-top: 2rem; padding: 1rem; background: #f7fafc; border-radius: 6px;">
                    <h6 style="color: #2d3748; margin-bottom: 0.5rem;">Notes</h6>
                    <p style="margin: 0; color: #4a5568;">{{ $facture->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Gestion du statut</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.factures.updateStatut', $facture) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="form-group">
                            <label for="statut">Statut <span class="text-danger">*</span></label>
                            <select name="statut" id="statut" class="form-control" required onchange="toggleDatePaiement()">
                                <option value="en_attente" {{ $facture->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="payee" {{ $facture->statut == 'payee' ? 'selected' : '' }}>Payée</option>
                                <option value="annulee" {{ $facture->statut == 'annulee' ? 'selected' : '' }}>Annulée</option>
                                <option value="rembourse" {{ $facture->statut == 'rembourse' ? 'selected' : '' }}>Remboursée</option>
                            </select>
                        </div>

                        <div class="form-group" id="datePaiementGroup" style="display: {{ $facture->statut == 'payee' ? 'block' : 'none' }};">
                            <label for="date_paiement">Date de paiement</label>
                            <input type="date" 
                                   name="date_paiement" 
                                   id="date_paiement" 
                                   class="form-control" 
                                   value="{{ $facture->date_paiement ? $facture->date_paiement->format('Y-m-d') : date('Y-m-d') }}">
                        </div>

                        <div class="form-group" id="modePaiementGroup" style="display: {{ $facture->statut == 'payee' ? 'block' : 'none' }};">
                            <label for="mode_paiement">Mode de paiement</label>
                            <select name="mode_paiement" id="mode_paiement" class="form-control">
                                <option value="">Sélectionner...</option>
                                <option value="especes" {{ $facture->mode_paiement == 'especes' ? 'selected' : '' }}>Espèces</option>
                                <option value="virement" {{ $facture->mode_paiement == 'virement' ? 'selected' : '' }}>Virement bancaire</option>
                                <option value="cheque" {{ $facture->mode_paiement == 'cheque' ? 'selected' : '' }}>Chèque</option>
                                <option value="carte" {{ $facture->mode_paiement == 'carte' ? 'selected' : '' }}>Carte bancaire</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-save"></i> Mettre à jour
                        </button>
                    </form>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.factures.download', $facture) }}" target="_blank" class="btn btn-primary" style="width: 100%; margin-bottom: 0.5rem;">
                        <i class="fas fa-download"></i> Télécharger la facture
                    </a>
                    <p class="small text-muted mb-2">Ouvre la facture avec le logo. Utilisez « Imprimer » puis « Enregistrer au format PDF » dans votre navigateur pour obtenir un PDF.</p>
                    <a href="{{ route('admin.reservations.index', ['reservation_id' => $facture->reservation_id]) }}" class="btn btn-info" style="width: 100%; margin-bottom: 0.5rem;">
                        <i class="fas fa-calendar"></i> Voir la réservation
                    </a>
                    <a href="{{ route('admin.objets.show', $facture->reservation->objet) }}" class="btn btn-secondary" style="width: 100%;">
                        <i class="fas fa-box"></i> Voir l'objet
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleDatePaiement() {
        const statut = document.getElementById('statut').value;
        const datePaiementGroup = document.getElementById('datePaiementGroup');
        const modePaiementGroup = document.getElementById('modePaiementGroup');

        if (statut === 'payee') {
            datePaiementGroup.style.display = 'block';
            modePaiementGroup.style.display = 'block';
        } else {
            datePaiementGroup.style.display = 'none';
            modePaiementGroup.style.display = 'none';
        }
    }
</script>
@endpush

@include('admin.layouts.footer')

