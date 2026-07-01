@extends('public.layouts.app')

@section('title', 'Mes réservations')

@push('styles')
<style>
    :root {
        --resa-bg: #fff;
        --resa-border: #e2e8f0;
        --resa-muted: #718096;
        --resa-text: #2d3748;
        --resa-primary: #667eea;
        --resa-radius: 10px;
        --resa-space: 1rem;
        --resa-space-sm: 0.5rem;
    }
    .reservations-container { max-width: 900px; margin: 0 auto; }
    .resa-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: var(--resa-space);
        flex-wrap: wrap;
        gap: var(--resa-space-sm);
    }
    .resa-page-header h1 { margin: 0; font-size: 1.5rem; font-weight: 600; color: var(--resa-text); }
    .filters-card {
        background: var(--resa-bg);
        padding: var(--resa-space);
        border-radius: var(--resa-radius);
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        margin-bottom: var(--resa-space);
        border: 1px solid var(--resa-border);
    }
    .filters-card .form-label { font-size: 0.8125rem; font-weight: 500; margin-bottom: 0.25rem; }
    .filters-card select { font-size: 0.875rem; max-width: 220px; }
    .reservations-list {
        background: var(--resa-bg);
        border-radius: var(--resa-radius);
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        border: 1px solid var(--resa-border);
        overflow: hidden;
    }
    .reservation-card {
        padding: var(--resa-space);
        border-bottom: 1px solid var(--resa-border);
        transition: background 0.15s ease;
    }
    .reservation-card:last-child { border-bottom: none; }
    .reservation-card:hover { background: #fafbfc; }
    .reservation-card.reservation-card--grouped { border-left: 4px solid var(--resa-primary); }
    .resa-group-banner {
        background: var(--resa-primary);
        color: #fff;
        padding: 0.6rem 1rem;
        border-radius: var(--resa-radius) var(--resa-radius) 0 0;
        margin: calc(-1 * var(--resa-space)) calc(-1 * var(--resa-space)) var(--resa-space);
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.25rem;
    }
    .resa-group-banner strong { font-weight: 600; }
    .resa-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: var(--resa-space-sm);
        margin-bottom: var(--resa-space-sm);
    }
    .resa-header h3 { margin: 0; font-size: 1.0625rem; font-weight: 600; color: var(--resa-text); line-height: 1.3; }
    .resa-meta { font-size: 0.8125rem; color: var(--resa-muted); margin-top: 0.2rem; }
    .resa-badge {
        padding: 0.35rem 0.65rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .resa-badge--attente { background: #fef3c7; color: #92400e; }
    .resa-badge--confirmee { background: #d1fae5; color: #065f46; }
    .resa-badge--annulee { background: #fee2e2; color: #991b1b; }
    .resa-details {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--resa-space-sm) var(--resa-space);
        font-size: 0.8125rem;
        color: var(--resa-muted);
    }
    .resa-details i { color: var(--resa-primary); width: 1em; text-align: center; margin-right: 0.25rem; }
    .resa-detail-label { color: var(--resa-muted); }
    .resa-detail-value { color: var(--resa-text); font-weight: 500; }
    .resa-footer {
        margin-top: var(--resa-space);
        padding-top: var(--resa-space);
        border-top: 1px solid var(--resa-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: var(--resa-space-sm);
    }
    .resa-price-block .resa-total { font-size: 1.125rem; font-weight: 700; color: var(--resa-text); }
    .resa-price-block .resa-caution { font-size: 0.8125rem; color: var(--resa-muted); margin-top: 0.15rem; }
    .resa-actions {
        display: flex;
        gap: 0.35rem;
        flex-wrap: wrap;
    }
    .resa-actions .btn { padding: 0.4rem 0.6rem; font-size: 0.8125rem; border-radius: 6px; }
    .resa-actions .btn i { font-size: 0.875rem; }
    .resa-versements {
        margin-top: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: #ecfdf5;
        border-radius: 6px;
        border: 1px solid #a7f3d0;
        font-size: 0.75rem;
    }
    .resa-versements strong { color: #065f46; }
    .resa-versements ul { margin: 0.25rem 0 0 0; padding-left: 1rem; color: #047857; }
    .resa-message { margin-top: 0.5rem; padding: 0.5rem 0.75rem; background: #f8fafc; border-radius: 6px; font-size: 0.8125rem; color: var(--resa-muted); }
    .resa-total-grouped {
        margin-top: var(--resa-space);
        padding: var(--resa-space-sm) var(--resa-space);
        border-top: 2px solid var(--resa-primary);
        background: #f8fafc;
        border-radius: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.9375rem;
        font-weight: 600;
        color: var(--resa-text);
    }
    .resa-item-divider { margin-top: var(--resa-space); padding-top: var(--resa-space); border-top: 1px solid var(--resa-border); }
    .resa-pagination { padding: var(--resa-space); text-align: center; }
    .resa-empty { text-align: center; padding: 3rem 1.5rem; color: var(--resa-muted); }
    .resa-empty .fa-calendar-times { font-size: 2.5rem; opacity: 0.4; margin-bottom: 0.75rem; }
    .resa-empty p { margin: 0.25rem 0; font-size: 0.9375rem; }
    .gap-2 { gap: 0.5rem; }
    @media (max-width: 768px) {
        .resa-details { grid-template-columns: repeat(2, 1fr); }
        .resa-header { flex-direction: column; align-items: flex-start; }
        .resa-footer { flex-direction: column; align-items: stretch; }
        .resa-actions { justify-content: flex-start; }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="reservations-container">
        <div class="resa-page-header">
            <h1><i class="fas fa-calendar-check"></i> Mes réservations</h1>
            <a href="{{ route('public.user.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>

        <div class="filters-card">
            <form method="GET" action="{{ route('public.user.reservations') }}">
                <div class="d-flex flex-wrap align-items-end gap-2">
                    <div class="form-group mb-0">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="">Tous</option>
                            <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="confirmee" {{ request('statut') == 'confirmee' ? 'selected' : '' }}>Confirmée</option>
                            <option value="annulee" {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Recherche</label>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control form-control-sm"
                               placeholder="Objet, catégorie...">
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-control form-control-sm">
                            <option value="">Tous</option>
                            <option value="objet" {{ request('type') === 'objet' ? 'selected' : '' }}>Objet</option>
                            <option value="service" {{ request('type') === 'service' ? 'selected' : '' }}>Service</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Du</label>
                        <input type="date"
                               name="date_from"
                               value="{{ request('date_from') }}"
                               class="form-control form-control-sm">
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Au</label>
                        <input type="date"
                               name="date_to"
                               value="{{ request('date_to') }}"
                               class="form-control form-control-sm">
                    </div>
                    @if(request()->hasAny(['statut','search','type','date_from','date_to']))
                        <a href="{{ route('public.user.reservations') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-times"></i> Réinitialiser</a>
                    @endif
                    <button type="submit" class="btn btn-sm btn-primary mb-0">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>

        <div class="reservations-list">
            @if($groupedReservations->count() > 0)
                @foreach($groupedReservations as $groupeId => $groupeReservations)
                    @php
                        $firstReservation = $groupeReservations->first();
                        $isMultiple = $groupeReservations->count() > 1;
                        $totalGroupe = 0;
                        $totalCautionGroupe = 0;
                        foreach ($groupeReservations as $res) {
                            $jours = $res->date_debut->diffInDays($res->date_fin) + 1;
                            $totalGroupe += $res->objet->prix_location * $jours;
                            $totalCautionGroupe += $res->objet->prix_caution ?? 0;
                        }
                    @endphp
                    <div class="reservation-card {{ $isMultiple ? 'reservation-card--grouped' : '' }}">
                        @if($isMultiple)
                            <div class="resa-group-banner">
                                <strong><i class="fas fa-layer-group"></i> Réservation groupée ({{ $groupeReservations->count() }} objet(s))</strong>
                                <span>{{ $firstReservation->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                        @else
                            @php $avisExistantIndividuel = $reservationIdsAvecAvis->contains($firstReservation->id); @endphp
                            <div class="resa-header">
                                <div style="display:flex; gap:0.75rem; align-items:center;">
                                    <div style="width: 54px; height: 44px; border-radius: 10px; overflow: hidden; background: #f3f4f6; border: 1px solid #e5e7eb; display:flex; align-items:center; justify-content:center; flex: 0 0 auto;">
                                        @if(!empty($firstReservation->objet->image))
                                            <img src="{{ asset($firstReservation->objet->image) }}"
                                                 alt="{{ $firstReservation->objet->nom }}"
                                                 style="width:100%; height:100%; object-fit:cover;">
                                        @else
                                            <i class="fas fa-image" style="color:#9ca3af;"></i>
                                        @endif
                                    </div>
                                    <div>
                                    <h3>{{ $firstReservation->objet->nom }}</h3>
                                    <p class="resa-meta">#{{ $firstReservation->id }} · {{ $firstReservation->created_at->format('d/m/Y H:i') }}</p>
                                    @php
                                        $modeleEcoOwner = $firstReservation->objet->admin->modele_economique ?? null;
                                    @endphp
                                    @if($modeleEcoOwner)
                                        <p class="resa-meta mb-0" style="{{ $modeleEcoOwner === 'paiement_client' ? 'color:#059669;' : 'color:#0ea5e9;' }}">
                                            <i class="fas fa-user-tie"></i>
                                            Modèle du propriétaire :
                                            {{ $modeleEcoOwner === 'paiement_client' ? 'Paiement client' : 'Commission prépayée' }}
                                        </p>
                                    @endif
                                    @if($firstReservation->statut == 'confirmee' && $firstReservation->photo_reception && !$avisExistantIndividuel)
                                        <p class="resa-meta mb-0" style="color: #0ea5e9;"><i class="fas fa-box-open"></i> Réception confirmée</p>
                                    @elseif($firstReservation->statut == 'confirmee' && $avisExistantIndividuel)
                                        <p class="resa-meta mb-0" style="color: #059669;"><i class="fas fa-star"></i> Avis donné</p>
                                    @endif
                                    </div>
                                </div>
                                <span class="resa-badge resa-badge--{{ $firstReservation->statut == 'en_attente' ? 'attente' : ($firstReservation->statut == 'confirmee' ? 'confirmee' : 'annulee') }}">
                                    @if($firstReservation->statut == 'en_attente')<i class="fas fa-clock"></i> En attente
                                    @elseif($firstReservation->statut == 'confirmee')<i class="fas fa-check"></i> Confirmée
                                    @else<i class="fas fa-times"></i> Annulée
                                    @endif
                                </span>
                            </div>
                        @endif

                        @foreach($groupeReservations as $reservation)
                            <div class="{{ !$loop->first ? 'resa-item-divider' : '' }}">
                                @if($isMultiple)
                                    @php $avisExistant = $reservationIdsAvecAvis->contains($reservation->id); @endphp
                                    <div class="resa-header">
                                        <div style="display:flex; gap:0.75rem; align-items:center;">
                                            <div style="width: 54px; height: 44px; border-radius: 10px; overflow: hidden; background: #f3f4f6; border: 1px solid #e5e7eb; display:flex; align-items:center; justify-content:center; flex: 0 0 auto;">
                                                @if(!empty($reservation->objet->image))
                                                    <img src="{{ asset($reservation->objet->image) }}"
                                                         alt="{{ $reservation->objet->nom }}"
                                                         style="width:100%; height:100%; object-fit:cover;">
                                                @else
                                                    <i class="fas fa-image" style="color:#9ca3af;"></i>
                                                @endif
                                            </div>
                                            <div>
                                            <h3 style="font-size: 1rem;">{{ $reservation->objet->nom }}</h3>
                                            @if($reservation->objet->admin)<p class="resa-meta mb-0">{{ $reservation->objet->admin->nom }}</p>@endif
                                            @php
                                                $modeleEcoOwnerLoop = $reservation->objet->admin->modele_economique ?? null;
                                            @endphp
                                            @if($modeleEcoOwnerLoop)
                                                <p class="resa-meta mb-0" style="{{ $modeleEcoOwnerLoop === 'paiement_client' ? 'color:#059669;' : 'color:#0ea5e9;' }}">
                                                    <i class="fas fa-user-tie"></i>
                                                    Modèle du propriétaire :
                                                    {{ $modeleEcoOwnerLoop === 'paiement_client' ? 'Paiement client' : 'Commission prépayée' }}
                                                </p>
                                            @endif
                                            @if($reservation->statut == 'confirmee' && $reservation->photo_reception && !$avisExistant)
                                                <p class="resa-meta mb-0" style="color: #0ea5e9;"><i class="fas fa-box-open"></i> Réception confirmée</p>
                                            @elseif($reservation->statut == 'confirmee' && $avisExistant)
                                                <p class="resa-meta mb-0" style="color: #059669;"><i class="fas fa-star"></i> Avis donné</p>
                                            @endif
                                            </div>
                                        </div>
                                        <span class="resa-badge resa-badge--{{ $reservation->statut == 'en_attente' ? 'attente' : ($reservation->statut == 'confirmee' ? 'confirmee' : 'annulee') }}">
                                            @if($reservation->statut == 'en_attente')<i class="fas fa-clock"></i> En attente
                                            @elseif($reservation->statut == 'confirmee')<i class="fas fa-check"></i> Confirmée
                                            @else<i class="fas fa-times"></i> Annulée
                                            @endif
                                        </span>
                                    </div>
                                @endif

                                <div class="resa-details">
                                    <div><span class="resa-detail-label"><i class="fas fa-calendar-alt"></i> Période</span><br><span class="resa-detail-value">{{ $reservation->date_debut->format('d/m/Y') }} → {{ $reservation->date_fin->format('d/m/Y') }}</span></div>
                                    <div><span class="resa-detail-label"><i class="fas fa-clock"></i> Durée</span><br><span class="resa-detail-value">{{ $reservation->date_debut->diffInDays($reservation->date_fin) + 1 }} jour(s)</span></div>
                                    <div><span class="resa-detail-label"><i class="fas fa-tag"></i> Catégorie</span><br><span class="resa-detail-value">{{ $reservation->objet->categorie->nom }}</span></div>
                                    <div><span class="resa-detail-label"><i class="fas fa-money-bill-wave"></i> Prix/jour</span><br><span class="resa-detail-value">{{ number_format($reservation->objet->prix_location, 0) }} XOF</span></div>
                                </div>

                                <div class="resa-footer">
                                    <div class="resa-price-block">
                                        <div class="resa-total">{{ number_format($reservation->objet->prix_location * ($reservation->date_debut->diffInDays($reservation->date_fin) + 1), 0) }} XOF</div>
                                        @if($reservation->objet->prix_caution)
                                            <div class="resa-caution">+ Caution {{ number_format($reservation->objet->prix_caution, 0) }} XOF</div>
                                            @php
                                                $versementsCautionSuccess = ($reservation->reversementOperations ?? collect())->filter(function ($op) {
                                                    if ($op->type !== 'caution') return false;
                                                    $s = $op->jeko_response['status'] ?? $op->jeko_response['transaction']['status'] ?? null;
                                                    return $s && strtolower($s) === 'success';
                                                });
                                            @endphp
                                            @if($versementsCautionSuccess->isNotEmpty())
                                                <div class="resa-versements">
                                                    <strong><i class="fas fa-history"></i> Versements caution</strong>
                                                    <ul>
                                                        @foreach($versementsCautionSuccess as $v)
                                                            <li>{{ number_format($v->montant, 0, ',', ' ') }} XOF @if(!empty($v->jeko_response['transaction']['executedAt'])){{ \Carbon\Carbon::parse($v->jeko_response['transaction']['executedAt'])->format('d/m/Y H:i') }}@else{{ $v->created_at->format('d/m/Y H:i') }}@endif <span class="badge badge-success" style="font-size: 0.65rem;">OK</span></li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                    <div class="resa-actions">
                                        <a href="{{ route('public.objets.show', $reservation->objet) }}" class="btn btn-primary btn-sm" title="Voir l'objet"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('public.user.reservations.show', $reservation) }}" class="btn btn-outline-secondary btn-sm" title="Historique versements"><i class="fas fa-history"></i></a>
                                        @php $litigeExistant = $reservationIdsAvecLitige->contains($reservation->id); $avisExistant = $reservationIdsAvecAvis->contains($reservation->id); @endphp
                                        @if($reservation->statut == 'confirmee' && !$reservation->photo_reception)
                                            <a href="{{ route('public.user.reservations.reception', $reservation) }}" class="btn btn-sm" style="background: #0ea5e9; color: #fff; border: none;" title="Confirmer réception"><i class="fas fa-box-open"></i></a>
                                        @elseif(
                                            $reservation->statut == 'confirmee'
                                            && $reservation->photo_reception
                                            && !$avisExistant
                                        )
                                            <a href="{{ route('public.avis.create', ['reservation_id' => $reservation->id]) }}" class="btn btn-sm" style="background: #059669; color: #fff; border: none;" title="Clôturer et noter"><i class="fas fa-camera"></i></a>
                                        @endif
                                        @if(!$litigeExistant)
                                            <a href="{{ route('public.litiges.create', ['reservation_id' => $reservation->id]) }}" class="btn btn-warning btn-sm" title="Créer un litige"><i class="fas fa-exclamation-triangle"></i></a>
                                        @endif
                                    </div>
                                </div>

                                @if($reservation->message && $loop->first)
                                    <div class="resa-message"><strong>Message :</strong> {{ $reservation->message }}</div>
                                @endif
                            </div>
                        @endforeach

                        @if($isMultiple)
                            <div class="resa-total-grouped">
                                <span>Total groupé</span>
                                <span>{{ number_format($totalGroupe + $totalCautionGroupe, 0) }} XOF @if($totalCautionGroupe > 0)<small style="font-weight: 400; color: var(--resa-muted);">(dont {{ number_format($totalCautionGroupe, 0) }} cautions)</small>@endif</span>
                            </div>
                        @endif
                    </div>
                @endforeach

                <div class="resa-pagination">
                    {{ $reservations->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            @else
                <div class="resa-empty">
                    <i class="fas fa-calendar-times"></i>
                    <p><strong>Aucune réservation</strong></p>
                    <p>Parcourez le catalogue pour réserver un objet.</p>
                    <a href="{{ route('public.objets.index') }}" class="btn btn-primary btn-sm mt-2"><i class="fas fa-search"></i> Parcourir</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

