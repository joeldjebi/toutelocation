@extends('public.layouts.app')

@section('title', 'Réservation multiple')

@push('styles')
<style>
    .reservation-container {
        max-width: 1000px;
        margin: 0 auto;
    }
    .reservation-header {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    .reservation-header h1 {
        color: #2d3748;
        margin-bottom: 1rem;
    }
    .objets-list {
        display: grid;
        gap: 1rem;
        margin-top: 1rem;
    }
    .reservation-object {
        display: flex;
        gap: 1.5rem;
        align-items: center;
        padding: 1rem;
        background: #f7fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .reservation-object img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        border-radius: 8px;
    }
    .reservation-form {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
    .price-summary {
        background: #f7fafc;
        padding: 1.5rem;
        border-radius: 8px;
        margin-top: 1.5rem;
    }
    .price-summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
    }
    .price-summary-total {
        display: flex;
        justify-content: space-between;
        padding-top: 1rem;
        border-top: 2px solid #e2e8f0;
        font-size: 1.25rem;
        font-weight: 700;
        color: #2d3748;
    }
    .objet-info {
        flex: 1;
    }
    .objet-prix-info {
        text-align: right;
        color: #2d3748;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="container">
    <a href="{{ route('public.objets.index') }}" class="btn btn-secondary" style="margin-bottom: 2rem;">
        <i class="fas fa-arrow-left"></i> Retour au catalogue
    </a>

    <div class="reservation-container">
        <div class="reservation-header">
            <h1>Réserver plusieurs objets</h1>
            <p style="color: #718096; margin-bottom: 1rem;">Vous avez sélectionné {{ $objets->count() }} objet(s) à réserver</p>
            <div class="objets-list">
                @foreach($objets as $objet)
                    <div class="reservation-object">
                        @if($objet->image)
                            <img src="/{{ $objet->image }}" alt="{{ $objet->nom }}">
                        @else
                            <div style="width: 80px; height: 80px; background: #e2e8f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #cbd5e0;">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                        <div class="objet-info">
                            <h3 style="margin-bottom: 0.5rem; color: #2d3748;">{{ $objet->nom }}</h3>
                            <div style="color: #718096; font-size: 0.875rem;">{{ $objet->categorie ? $objet->categorie->nom : 'Sans catégorie' }}</div>
                            @if($objet->admin)
                                <div style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem;">
                                    Propriétaire : {{ $objet->admin->nom }}
                                </div>
                            @endif
                        </div>
                        <div class="objet-prix-info">
                            <div>{{ number_format($objet->prix_location, 0) }} XOF/jour</div>
                            @if($objet->prix_caution)
                                <div style="font-size: 0.875rem; color: #718096; margin-top: 0.25rem;">
                                    + {{ number_format($objet->prix_caution, 0) }} XOF caution
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="reservation-form">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('public.objets.reservation.multiple.store') }}" method="POST" id="reservationForm">
                @csrf

                @foreach($objets as $objet)
                    <input type="hidden" name="objets[]" value="{{ $objet->id }}">
                @endforeach

                <h3 style="margin-bottom: 1.5rem; color: #2d3748;">Vos informations</h3>

                @php $currentClient = Auth::guard('web')->user() ?? Auth::guard('admin')->user(); @endphp
                @if($currentClient)
                    <div class="alert alert-success" style="margin-bottom: 1.5rem;">
                        <i class="fas fa-user-check"></i> Vous êtes connecté en tant que <strong>{{ $currentClient->name ?? ($currentClient->nom . ' ' . $currentClient->prenoms) }}</strong>
                    </div>
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nom *</label>
                        <input type="text"
                               name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $currentClient ? ($currentClient->nom ?? '') : '') }}"
                               required>
                        @error('nom')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Prénoms *</label>
                        <input type="text"
                               name="prenoms"
                               class="form-control @error('prenoms') is-invalid @enderror"
                               value="{{ old('prenoms', $currentClient ? ($currentClient->prenoms ?? '') : '') }}"
                               required>
                        @error('prenoms')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $currentClient ? $currentClient->email : '') }}"
                               {{ $currentClient ? 'readonly' : 'required' }}
                               style="{{ $currentClient ? 'background-color: #f7fafc;' : '' }}">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        @if($currentClient)
                            <small style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                                <i class="fas fa-info-circle"></i> L'email de votre compte ne peut pas être modifié
                            </small>
                        @endif
                    </div>

                    <div class="form-group">
                        <label class="form-label">Téléphone *</label>
                        <input type="tel"
                               name="telephone"
                               class="form-control @error('telephone') is-invalid @enderror"
                               value="{{ old('telephone', $currentClient ? ($currentClient->telephone ?? $currentClient->mobile ?? '') : '') }}"
                               required>
                        @error('telephone')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @if(!$currentClient)
                <div class="form-group" style="background: #f7fafc; padding: 1.5rem; border-radius: 8px; margin-top: 1rem; border: 1px solid #e2e8f0;">
                    <div style="display: flex; align-items: start; gap: 0.75rem; margin-bottom: 1rem;">
                        <input type="checkbox"
                               name="creer_compte"
                               id="creer_compte"
                               value="1"
                               {{ old('creer_compte') ? 'checked' : '' }}
                               style="margin-top: 0.25rem;">
                        <label for="creer_compte" style="margin: 0; cursor: pointer;">
                            <strong>Créer un compte pour faciliter vos prochaines réservations</strong>
                            <div style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem;">
                                Vous pourrez suivre vos réservations et réserver plus rapidement
                            </div>
                        </label>
                    </div>
                    <div id="passwordFields" style="display: none;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Mot de passe *</label>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimum 8 caractères">
                            @error('password')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                            <small style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                                Le mot de passe doit contenir au moins 8 caractères
                            </small>
                        </div>
                    </div>
                </div>
                @endif

                <h3 style="margin: 2rem 0 1.5rem; color: #2d3748;">Période de location</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Date de début *</label>
                        <input type="date"
                               name="date_debut"
                               id="date_debut"
                               class="form-control @error('date_debut') is-invalid @enderror"
                               value="{{ old('date_debut') }}"
                               required
                               min="{{ date('Y-m-d') }}">
                        @error('date_debut')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Date de fin *</label>
                        <input type="date"
                               name="date_fin"
                               id="date_fin"
                               class="form-control @error('date_fin') is-invalid @enderror"
                               value="{{ old('date_fin') }}"
                               required>
                        @error('date_fin')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Message (optionnel)</label>
                    <textarea name="message"
                              class="form-control @error('message') is-invalid @enderror"
                              rows="4"
                              placeholder="Informations complémentaires...">{{ old('message') }}</textarea>
                    @error('message')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="price-summary" id="priceSummary" style="display: none;">
                    <h4 style="margin-bottom: 1rem; color: #2d3748;">Récapitulatif</h4>
                    <div id="objetsSummary"></div>
                    <div class="price-summary-item">
                        <span>Nombre de jours</span>
                        <span id="nbJours">-</span>
                    </div>
                    <div class="price-summary-total">
                        <span>Total</span>
                        <span id="totalPrix">-</span>
                    </div>
                </div>

                <div style="margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.125rem;">
                        <i class="fas fa-paper-plane"></i> Envoyer les demandes de réservation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const objets = [
        @foreach($objets as $objet)
        {
            id: {{ $objet->id }},
            nom: @json($objet->nom),
            prix_location: {{ $objet->prix_location }},
            prix_caution: {{ $objet->prix_caution ?? 0 }},
        },
        @endforeach
    ];
    const dateDebutInput = document.getElementById('date_debut');
    const dateFinInput = document.getElementById('date_fin');
    const priceSummary = document.getElementById('priceSummary');
    const objetsSummary = document.getElementById('objetsSummary');
    const nbJoursSpan = document.getElementById('nbJours');
    const totalPrixSpan = document.getElementById('totalPrix');

    function calculatePrice() {
        const dateDebut = dateDebutInput.value;
        const dateFin = dateFinInput.value;

        if (dateDebut && dateFin && dateFin > dateDebut) {
            const debut = new Date(dateDebut);
            const fin = new Date(dateFin);
            const diffTime = Math.abs(fin - debut);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            if (diffDays > 0) {
                let totalLocation = 0;
                let totalCaution = 0;
                let summaryHtml = '';

                objets.forEach(objet => {
                    const location = objet.prix_location * diffDays;
                    const caution = objet.prix_caution || 0;
                    totalLocation += location;
                    totalCaution += caution;

                    summaryHtml += `
                        <div class="price-summary-item">
                            <span>${objet.nom}</span>
                            <span>${new Intl.NumberFormat('fr-FR').format(location)} XOF</span>
                        </div>
                    `;
                });

                if (totalCaution > 0) {
                    summaryHtml += `
                        <div class="price-summary-item">
                            <span>Total cautions</span>
                            <span>${new Intl.NumberFormat('fr-FR').format(totalCaution)} XOF</span>
                        </div>
                    `;
                }

                objetsSummary.innerHTML = summaryHtml;
                nbJoursSpan.textContent = diffDays + ' jour(s)';
                totalPrixSpan.textContent = new Intl.NumberFormat('fr-FR').format(totalLocation + totalCaution) + ' XOF';
                priceSummary.style.display = 'block';
            } else {
                priceSummary.style.display = 'none';
            }
        } else {
            priceSummary.style.display = 'none';
        }
    }

    dateDebutInput.addEventListener('change', function() {
        if (this.value) {
            dateFinInput.min = this.value;
        }
        calculatePrice();
    });

    dateFinInput.addEventListener('change', calculatePrice);

    // Gestion de l'affichage du champ mot de passe
    const creerCompteCheckbox = document.getElementById('creer_compte');
    const passwordFields = document.getElementById('passwordFields');
    const passwordInput = document.getElementById('password');

    if (creerCompteCheckbox) {
        creerCompteCheckbox.addEventListener('change', function() {
            if (this.checked) {
                passwordFields.style.display = 'block';
                passwordInput.required = true;
            } else {
                passwordFields.style.display = 'none';
                passwordInput.required = false;
                passwordInput.value = '';
            }
        });

        // Afficher le champ si déjà coché (après erreur de validation)
        if (creerCompteCheckbox.checked) {
            passwordFields.style.display = 'block';
            passwordInput.required = true;
        }
    }
</script>
@endpush
@endsection

