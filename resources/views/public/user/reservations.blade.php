@extends('public.layouts.app')

@section('title', 'Mes réservations')

@push('styles')
<style>
    .reservations-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .filters-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    .reservations-list {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .reservation-card {
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        transition: background 0.2s;
    }
    .reservation-card:hover {
        background: #f7fafc;
    }
    .reservation-card:last-child {
        border-bottom: none;
    }
    .reservation-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 1rem;
    }
    .reservation-header h3 {
        margin: 0;
        color: #2d3748;
    }
    .reservation-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }
    .detail-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #718096;
        font-size: 0.875rem;
    }
    .detail-item i {
        color: #667eea;
    }
    .badge-statut {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .badge-en_attente {
        background: #fef3c7;
        color: #92400e;
    }
    .badge-confirmee {
        background: #d1fae5;
        color: #065f46;
    }
    .badge-annulee {
        background: #fee2e2;
        color: #991b1b;
    }
    .price-highlight {
        font-size: 1.25rem;
        font-weight: 700;
        color: #2d3748;
        margin-top: 0.5rem;
    }
    @media (max-width: 768px) {
        .reservation-header {
            flex-direction: column;
            gap: 1rem;
        }
        .reservation-details {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="reservations-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="color: #2d3748;"><i class="fas fa-calendar-check"></i> Mes réservations</h1>
            <a href="{{ route('public.user.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <div class="filters-card">
            <form method="GET" action="{{ route('public.user.reservations') }}">
                <div style="display: grid; grid-template-columns: 1fr auto; gap: 1rem; align-items: end;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Filtrer par statut</label>
                        <select name="statut" class="form-control" onchange="this.form.submit()">
                            <option value="">Tous les statuts</option>
                            <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="confirmee" {{ request('statut') == 'confirmee' ? 'selected' : '' }}>Confirmée</option>
                            <option value="annulee" {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                        </select>
                    </div>
                    @if(request('statut'))
                        <a href="{{ route('public.user.reservations') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Réinitialiser
                        </a>
                    @endif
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
                    <div class="reservation-card" style="{{ $isMultiple ? 'border-left: 4px solid #667eea;' : '' }}">
                        @if($isMultiple)
                            <div style="background: #667eea; color: white; padding: 0.75rem 1rem; border-radius: 8px 8px 0 0; margin: -1.5rem -1.5rem 1rem -1.5rem;">
                                <strong><i class="fas fa-layer-group"></i> Réservation groupée ({{ $groupeReservations->count() }} objet(s))</strong>
                                <div style="font-size: 0.875rem; margin-top: 0.25rem; opacity: 0.9;">
                                    {{ $firstReservation->created_at->format('d/m/Y à H:i') }}
                                </div>
                            </div>
                        @else
                            @php
                                $avisExistantIndividuel = \App\Models\Avis::where('reservation_id', $firstReservation->id)
                                    ->where('user_id', auth()->id())
                                    ->exists();
                            @endphp
                            <div class="reservation-header">
                                <div>
                                    <h3>{{ $firstReservation->objet->nom }}</h3>
                                    <p style="color: #718096; margin: 0.25rem 0 0 0; font-size: 0.875rem;">
                                        Réservation #{{ $firstReservation->id }} • {{ $firstReservation->created_at->format('d/m/Y à H:i') }}
                                    </p>
                                    @if($firstReservation->statut == 'confirmee' && $avisExistantIndividuel)
                                        <p style="color: #48bb78; margin: 0.25rem 0 0 0; font-size: 0.875rem;">
                                            <i class="fas fa-star"></i> Avis donné
                                        </p>
                                    @endif
                                </div>
                                <span class="badge-statut badge-{{ $firstReservation->statut }}">
                                    @if($firstReservation->statut == 'en_attente')
                                        <i class="fas fa-clock"></i> En attente
                                    @elseif($firstReservation->statut == 'confirmee')
                                        <i class="fas fa-check"></i> Confirmée
                                    @else
                                        <i class="fas fa-times"></i> Annulée
                                    @endif
                                </span>
                            </div>
                        @endif

                        @foreach($groupeReservations as $reservation)
                            <div style="{{ !$loop->first ? 'margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;' : '' }}">
                                @if($isMultiple)
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                                        <div>
                                            <h4 style="margin: 0; color: #2d3748;">{{ $reservation->objet->nom }}</h4>
                                            @if($reservation->objet->admin)
                                                <p style="color: #718096; margin: 0.25rem 0 0 0; font-size: 0.875rem;">
                                                    Propriétaire : {{ $reservation->objet->admin->nom }}
                                                </p>
                                            @endif
                                            @php
                                                $avisExistant = \App\Models\Avis::where('reservation_id', $reservation->id)
                                                    ->where('user_id', auth()->id())
                                                    ->exists();
                                            @endphp
                                            @if($reservation->statut == 'confirmee' && $avisExistant)
                                                <p style="color: #48bb78; margin: 0.25rem 0 0 0; font-size: 0.875rem;">
                                                    <i class="fas fa-star"></i> Avis donné
                                                </p>
                                            @endif
                                        </div>
                                        <span class="badge-statut badge-{{ $reservation->statut }}">
                                            @if($reservation->statut == 'en_attente')
                                                <i class="fas fa-clock"></i> En attente
                                            @elseif($reservation->statut == 'confirmee')
                                                <i class="fas fa-check"></i> Confirmée
                                            @else
                                                <i class="fas fa-times"></i> Annulée
                                            @endif
                                        </span>
                                    </div>
                                @endif

                                <div class="reservation-details">
                                    <div class="detail-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <div>
                                            <strong>Période :</strong><br>
                                            {{ $reservation->date_debut->format('d/m/Y') }} - {{ $reservation->date_fin->format('d/m/Y') }}
                                        </div>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-clock"></i>
                                        <div>
                                            <strong>Durée :</strong><br>
                                            {{ $reservation->date_debut->diffInDays($reservation->date_fin) + 1 }} jour(s)
                                        </div>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-tag"></i>
                                        <div>
                                            <strong>Catégorie :</strong><br>
                                            {{ $reservation->objet->categorie->nom }}
                                        </div>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-money-bill-wave"></i>
                                        <div>
                                            <strong>Prix/jour :</strong><br>
                                            {{ number_format($reservation->objet->prix_location, 0) }} XOF
                                        </div>
                                    </div>
                                </div>

                                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div class="price-highlight">
                                            Total : {{ number_format($reservation->objet->prix_location * ($reservation->date_debut->diffInDays($reservation->date_fin) + 1), 0) }} XOF
                                        </div>
                                        @if($reservation->objet->prix_caution)
                                            <p style="margin: 0.25rem 0 0 0; color: #718096; font-size: 0.875rem;">
                                                + Caution : {{ number_format($reservation->objet->prix_caution, 0) }} XOF
                                            </p>
                                        @endif
                                    </div>
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                <a href="{{ route('public.objets.show', $reservation->objet) }}" class="btn btn-primary">
                                    <i class="fas fa-eye"></i> Voir l'objet
                                </a>
                                @php
                                    $litigeExistant = \App\Models\Litige::where('reservation_id', $reservation->id)
                                        ->where('user_id', auth()->id())
                                        ->whereIn('statut', ['ouvert', 'en_cours'])
                                        ->exists();
                                    $avisExistant = \App\Models\Avis::where('reservation_id', $reservation->id)
                                        ->where('user_id', auth()->id())
                                        ->exists();
                                @endphp
                                @if($reservation->statut == 'confirmee' && !$avisExistant)
                                    <a href="{{ route('public.avis.create', ['reservation_id' => $reservation->id]) }}" class="btn btn-success" style="background: #48bb78; color: white; border: none;">
                                        <i class="fas fa-star"></i> Donner mon avis
                                    </a>
                                @endif
                                @if(!$litigeExistant)
                                    <a href="{{ route('public.litiges.create', ['reservation_id' => $reservation->id]) }}" class="btn btn-warning" style="background: #f59e0b; color: white; border: none;">
                                        <i class="fas fa-exclamation-triangle"></i> Créer un litige
                                    </a>
                                @endif
                            </div>
                                </div>

                                @if($reservation->message && $loop->first)
                                    <div style="margin-top: 1rem; padding: 1rem; background: #f7fafc; border-radius: 8px;">
                                        <strong style="color: #2d3748;">Votre message :</strong>
                                        <p style="margin: 0.5rem 0 0 0; color: #718096;">{{ $reservation->message }}</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach

                        @if($isMultiple)
                            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px solid #667eea; background: #f7fafc; padding: 1rem; border-radius: 8px;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <strong style="color: #2d3748; font-size: 1.125rem;">Total de la réservation groupée :</strong>
                                    <div style="text-align: right;">
                                        <div style="font-size: 1.5rem; font-weight: 700; color: #2d3748;">
                                            {{ number_format($totalGroupe + $totalCautionGroupe, 0) }} XOF
                                        </div>
                                        @if($totalCautionGroupe > 0)
                                            <div style="font-size: 0.875rem; color: #718096; margin-top: 0.25rem;">
                                                (dont {{ number_format($totalCautionGroupe, 0) }} XOF de cautions)
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach

                <div style="padding: 1.5rem; text-align: center;">
                    {{ $reservations->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            @else
                <div style="text-align: center; padding: 4rem 2rem; color: #718096;">
                    <i class="fas fa-calendar-times fa-4x" style="margin-bottom: 1rem; opacity: 0.5;"></i>
                    <h3>Aucune réservation</h3>
                    <p>Vous n'avez pas encore de réservations.</p>
                    <a href="{{ route('public.objets.index') }}" class="btn btn-primary" style="margin-top: 1rem;">
                        <i class="fas fa-search"></i> Parcourir le catalogue
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

