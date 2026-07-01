@extends('public.layouts.app')

@section('title', 'Réservation #' . $reservation->id . ' – Historique des versements')

@push('styles')
<style>
    .detail-card { background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 1.5rem; }
    .detail-item { display: flex; align-items: center; gap: 0.5rem; color: #718096; font-size: 0.875rem; margin-bottom: 0.5rem; }
    .detail-item i { color: #667eea; }
    .badge-statut { padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 500; }
    .badge-confirmee { background: #d1fae5; color: #065f46; }
    .badge-en_attente { background: #fef3c7; color: #92400e; }
    .badge-annulee { background: #fee2e2; color: #991b1b; }
    .versement-list { margin: 0.5rem 0 0 0; padding-left: 1.25rem; font-size: 0.875rem; }
    .versement-box { margin-top: 1rem; padding: 1rem; border-radius: 8px; border: 1px solid #a7f3d0; background: #ecfdf5; }
    .versement-box h6 { color: #065f46; margin: 0 0 0.5rem 0; }
</style>
@endpush

@section('content')
<div class="container">
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h1 style="color: #2d3748; margin: 0;"><i class="fas fa-file-invoice"></i> Réservation #{{ $reservation->id }}</h1>
            <a href="{{ route('public.user.reservations') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour aux réservations</a>
        </div>

        <div class="detail-card">
            <h2 style="margin: 0 0 1rem 0; color: #2d3748; font-size: 1.25rem;">{{ $reservation->objet->nom }}</h2>
            <div class="detail-item"><i class="fas fa-calendar-alt"></i> {{ $reservation->date_debut->format('d/m/Y') }} – {{ $reservation->date_fin->format('d/m/Y') }} ({{ $reservation->date_debut->diffInDays($reservation->date_fin) + 1 }} jour(s))</div>
            <div class="detail-item"><i class="fas fa-tag"></i> {{ $reservation->objet->categorie->nom }}</div>
            <div class="detail-item"><i class="fas fa-money-bill-wave"></i> Total location : {{ number_format($reservation->objet->prix_location * ($reservation->date_debut->diffInDays($reservation->date_fin) + 1), 0, ',', ' ') }} XOF</div>
            @if($reservation->objet->prix_caution > 0)
                <div class="detail-item"><i class="fas fa-shield-alt"></i> Caution : {{ number_format($reservation->objet->prix_caution, 0, ',', ' ') }} XOF</div>
            @endif
            <p style="margin: 0.75rem 0 0 0;">
                <span class="badge-statut badge-{{ $reservation->statut }}">
                    @if($reservation->statut == 'en_attente') En attente
                    @elseif($reservation->statut == 'confirmee') Confirmée
                    @else Annulée
                    @endif
                </span>
            </p>
        </div>

        @php
            $ops = $reservation->reversementOperations ?? collect();
            $isSuccess = function ($op) {
                $s = $op->jeko_response['status'] ?? $op->jeko_response['transaction']['status'] ?? null;
                return $s && strtolower($s) === 'success';
            };
            $versementsLocation = $ops->where('type', 'location')->filter($isSuccess);
            $versementsCaution = $ops->where('type', 'caution')->filter($isSuccess);
        @endphp

        <div class="detail-card">
            <h3 style="margin: 0 0 1rem 0; color: #2d3748; font-size: 1.1rem;"><i class="fas fa-history"></i> Historique des versements</h3>

            @if($versementsLocation->isNotEmpty())
                <div class="versement-box">
                    <h6><i class="fas fa-hand-holding-usd"></i> Versements location (au loueur)</h6>
                    <ul class="versement-list" style="color: #047857;">
                        @foreach($versementsLocation as $v)
                            <li>
                                {{ number_format($v->montant, 0, ',', ' ') }} XOF
                                @if(!empty($v->jeko_response['transaction']['executedAt']))
                                    le {{ \Carbon\Carbon::parse($v->jeko_response['transaction']['executedAt'])->format('d/m/Y à H:i') }}
                                @else
                                    {{ $v->created_at->format('d/m/Y à H:i') }}
                                @endif
                                <span class="badge badge-success" style="font-size: 0.7rem;">Effectué</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($reservation->objet->prix_caution > 0)
                @if($versementsCaution->isNotEmpty())
                    <div class="versement-box">
                        <h6><i class="fas fa-undo"></i> Versements caution (restitution client)</h6>
                        <ul class="versement-list" style="color: #047857;">
                            @foreach($versementsCaution as $v)
                                <li>
                                    {{ number_format($v->montant, 0, ',', ' ') }} XOF
                                    @if(!empty($v->jeko_response['transaction']['executedAt']))
                                        le {{ \Carbon\Carbon::parse($v->jeko_response['transaction']['executedAt'])->format('d/m/Y à H:i') }}
                                    @else
                                        {{ $v->created_at->format('d/m/Y à H:i') }}
                                    @endif
                                    <span class="badge badge-success" style="font-size: 0.7rem;">Effectué</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <p style="color: #718096; font-size: 0.875rem; margin: 0;">Aucun versement de caution effectué pour le moment.</p>
                @endif
            @endif

            @if($versementsLocation->isEmpty() && $versementsCaution->isEmpty())
                <p style="color: #718096; font-size: 0.875rem; margin: 0;">Aucun versement enregistré avec le statut « effectué » pour cette réservation.</p>
            @endif
        </div>
    </div>
</div>
@endsection
