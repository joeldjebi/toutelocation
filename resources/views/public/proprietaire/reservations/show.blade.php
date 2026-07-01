@extends('public.layouts.app')

@section('title', 'Réservation #' . $reservation->id)

@include('public.proprietaire.styles')
@push('styles')
<style>
    .proprio-section { background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); border: 1px solid #f0f0f0; overflow: hidden; }
    .resa-detail-block { background: #f9fafb; border-radius: 12px; padding: 1.25rem 1.5rem; margin-bottom: 1rem; border: 1px solid #f3f4f6; }
    .resa-detail-block:last-child { margin-bottom: 0; }
    .resa-detail-block h6 { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; margin-bottom: 0.75rem; }
    .resa-detail-block .client-name { font-size: 1.1rem; font-weight: 600; color: #111827; }
    .resa-detail-block p { margin: 0; font-size: 0.95rem; color: #374151; line-height: 1.5; }
    .resa-detail-block a { color: #059669; text-decoration: none; }
    .resa-detail-block a:hover { text-decoration: underline; }
    .resa-objet-img { width: 100%; max-height: 200px; object-fit: cover; border-radius: 10px; border: 1px solid #e5e7eb; }
    .resa-message-block { background: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; padding: 1.25rem 1.5rem; }
    .resa-retour-section { border-top: 1px solid #e5e7eb; padding-top: 1.5rem; margin-top: 1.5rem; }
    .resa-retour-section h6 { font-size: 0.8rem; font-weight: 600; color: #6b7280; margin-bottom: 0.75rem; }
    .resa-retour-section .resa-photo-thumb { max-height: 200px; object-fit: cover; border-radius: 10px; border: 1px solid #e5e7eb; display: block; }
    .resa-prix-big { font-size: 1.5rem; font-weight: 700; color: #059669; }
    .resa-page-title { font-size: 1.25rem; font-weight: 700; color: #111827; margin-bottom: 0; }
    .resa-badge { display: inline-block; padding: 0.35rem 0.75rem; border-radius: 8px; font-size: 0.8rem; font-weight: 500; }
    .resa-badge.en_attente { background: #fef3c7; color: #92400e; }
    .resa-badge.confirmee { background: #d1fae5; color: #065f46; }
    .resa-badge.annulee { background: #fee2e2; color: #991b1b; }
    .resa-actions-bar { background: #fafafa; border-top: 1px solid #e5e7eb; padding: 1.25rem 1.5rem; border-radius: 0 0 12px 12px; }
</style>
@endpush

@section('content')
@php $adminId = auth()->user()->admin->id; @endphp
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <p class="mb-3">
                <a href="{{ route('public.user.proprietaire.reservations.index') }}" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i> Retour aux demandes</a>
            </p>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show py-2" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <div class="proprio-section">
                <div class="p-4 pb-0">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                        <h1 class="resa-page-title mb-0"><i class="fas fa-file-invoice text-success me-2"></i>Réservation #{{ $reservation->id }}</h1>
                        <span class="resa-badge {{ $reservation->statut }}">
                            @if($reservation->statut == 'en_attente') En attente
                            @elseif($reservation->statut == 'confirmee') Confirmée
                            @else Annulée
                            @endif
                        </span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-5">
                            <div class="resa-detail-block h-100">
                                <h6><i class="fas fa-user me-1"></i> Client</h6>
                                <p class="client-name">{{ $reservation->nom }} {{ $reservation->prenoms }}</p>
                                <p class="mb-1"><i class="fas fa-envelope text-muted me-2" style="width: 1rem;"></i><a href="mailto:{{ $reservation->email }}">{{ $reservation->email }}</a></p>
                                <p class="mb-0"><i class="fas fa-phone text-muted me-2" style="width: 1rem;"></i><a href="tel:{{ $reservation->telephone }}">{{ $reservation->telephone }}</a></p>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="resa-detail-block h-100">
                                <h6><i class="fas fa-box me-1"></i> Objet & période</h6>
                                <div class="row g-3 align-items-start">
                                    @if($reservation->objet->image)
                                        <div class="col-auto">
                                            <a href="{{ asset($reservation->objet->image) }}" target="_blank" rel="noopener">
                                                <img src="{{ asset($reservation->objet->image) }}" alt="" class="resa-objet-img" style="width: 160px;">
                                            </a>
                                        </div>
                                    @endif
                                    <div class="col">
                                        <p class="mb-1"><strong>{{ $reservation->objet->nom }}</strong></p>
                                        <p class="mb-1 text-muted"><i class="fas fa-calendar-alt me-1"></i>{{ $reservation->date_debut->format('d/m/Y') }} – {{ $reservation->date_fin->format('d/m/Y') }} <span class="badge bg-light text-dark">({{ $reservation->date_debut->diffInDays($reservation->date_fin) + 1 }} jour(s))</span></p>
                                        <p class="mb-0 resa-prix-big">{{ number_format($reservation->objet->prix_location * ($reservation->date_debut->diffInDays($reservation->date_fin) + 1), 0, ',', ' ') }} FCFA</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($reservation->message)
                        <div class="resa-message-block mt-3">
                            <h6 class="mb-2"><i class="fas fa-comment-dots me-1"></i> Message du client</h6>
                            <p class="mb-0">{{ $reservation->message }}</p>
                        </div>
                    @endif

                    @if($reservation->photo_reception || $reservation->photo_fin || $reservation->avis)
                        <div class="resa-retour-section">
                            <h6><i class="fas fa-camera me-1"></i> Retour client</h6>
                            <div class="row g-4">
                                @if($reservation->photo_reception)
                                    <div class="col-md-6">
                                        <p class="small text-muted mb-1">Photo à la réception</p>
                                        <a href="{{ asset($reservation->photo_reception) }}" target="_blank" rel="noopener">
                                            <img src="{{ asset($reservation->photo_reception) }}" alt="Réception" class="resa-photo-thumb img-fluid">
                                        </a>
                                        @if($reservation->commentaire_reception)
                                            <p class="small mb-0 mt-2 text-muted">{{ $reservation->commentaire_reception }}</p>
                                        @endif
                                    </div>
                                @endif
                                @if($reservation->photo_fin || $reservation->avis)
                                    <div class="col-md-6">
                                        <p class="small text-muted mb-1">Fin de location</p>
                                        @if($reservation->photo_fin)
                                            <a href="{{ asset($reservation->photo_fin) }}" target="_blank" rel="noopener">
                                                <img src="{{ asset($reservation->photo_fin) }}" alt="Fin" class="resa-photo-thumb img-fluid">
                                            </a>
                                        @endif
                                        @if($reservation->avis)
                                            <p class="mb-0 mt-2">
                                                <span class="text-warning">@for($i = 1; $i <= $reservation->avis->note; $i++)★@endfor</span> <strong>{{ $reservation->avis->note }}/5</strong>
                                                @if($reservation->avis->commentaire)<br><span class="small text-muted">{{ $reservation->avis->commentaire }}</span>@endif
                                            </p>
                                        @elseif($reservation->commentaire_fin)
                                            <p class="small mb-0 mt-2 text-muted">{{ $reservation->commentaire_fin }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <div class="resa-actions-bar d-flex flex-wrap align-items-center gap-2">
                    @php
                        $peutConfirmerReception = $reservation->statut === 'confirmee'
                            && ($reservation->objet->admin->modele_economique ?? null) === 'paiement_client'
                            && !$reservation->loueur_confirme_reception
                            && ($reservation->cloturee_at || $reservation->photo_reception)
                            && (int) $reservation->objet->admin_id === (int) $adminId;
                        $dateFinPlus24h = $reservation->date_fin->copy()->addHours(24);
                        $peutCloturer = $reservation->statut === 'confirmee'
                            && ($reservation->objet->admin->modele_economique ?? null) === 'paiement_client'
                            && !$reservation->cloturee_at
                            && now()->gte($dateFinPlus24h)
                            && (int) $reservation->objet->admin_id === (int) $adminId;
                    @endphp
                    @if($reservation->statut == 'en_attente' && (int) $reservation->objet->admin_id === (int) $adminId)
                        <form action="{{ route('public.user.proprietaire.reservations.updateStatut', $reservation) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="statut" value="confirmee">
                            <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i>Confirmer</button>
                        </form>
                        <form action="{{ route('public.user.proprietaire.reservations.updateStatut', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('Annuler cette réservation ?');">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="statut" value="annulee">
                            <button type="submit" class="btn btn-outline-danger"><i class="fas fa-times me-1"></i>Annuler</button>
                        </form>
                    @elseif($peutConfirmerReception || $peutCloturer)
                        @if($peutConfirmerReception)
                            <span class="small text-muted me-2">Le client a clôturé : confirmez que vous avez reçu l'objet intact.</span>
                            <form action="{{ route('public.user.proprietaire.reservations.confirmerReception', $reservation) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-info"><i class="fas fa-check-double me-1"></i>J'ai reçu l'objet intact</button>
                            </form>
                        @endif
                        @if($peutCloturer)
                            <form action="{{ route('public.user.proprietaire.reservations.cloturerParProprietaire', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('Clôturer cette réservation (client absent) ?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-warning"><i class="fas fa-lock me-1"></i>Clôturer</button>
                            </form>
                        @endif
                    @endif
                    <a href="{{ route('public.user.proprietaire.reservations.index') }}" class="btn btn-secondary ms-auto"><i class="fas fa-list me-1"></i>Liste des demandes</a>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
