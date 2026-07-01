@extends('public.layouts.app')

@section('title', 'Litige #' . $litige->id)

@include('public.proprietaire.styles')
@push('styles')
<style>
    .message-item { padding: 1rem; border-radius: 8px; margin-bottom: 0.75rem; border-left: 4px solid; }
    .message-user { background: #f0f4ff; border-left-color: #4e73df; }
    .message-admin { background: #fff7ed; border-left-color: #f6c23e; }
    .message-author { font-weight: 600; }
    .message-date { font-size: 0.85rem; color: #6b7280; }
    .badge-statut { padding: 0.35rem 0.65rem; }
    .badge-ouvert { background: #dbeafe; color: #1e40af; }
    .badge-en_cours { background: #fef3c7; color: #92400e; }
    .badge-resolu { background: #d1fae5; color: #065f46; }
    .badge-ferme { background: #e5e7eb; color: #374151; }
    .badge-urgente, .badge-haute, .badge-moyenne, .badge-basse { font-size: 0.8rem; padding: 0.25rem 0.5rem; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <h1 class="h4 mb-4">Litige #{{ $litige->id }}</h1>
            <p class="mb-4"><a href="{{ route('public.user.proprietaire.litiges.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Retour</a></p>

            @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

            <div class="proprio-section mb-4">
                <div class="proprio-section-header"><h2 class="mb-0">Informations</h2></div>
                <div class="p-4">
                    <p><strong>Sujet :</strong> {{ $litige->sujet }}</p>
                    <p><strong>Description :</strong></p>
                    <p class="bg-light p-3 rounded">{{ $litige->description }}</p>
                    <p class="mb-0 small text-muted">
                        Statut : <span class="badge-statut badge-{{ $litige->statut }}">{{ $litige->statut }}</span>
                        Priorité : <span class="badge badge-{{ $litige->priorite }}">{{ $litige->priorite }}</span>
                        · Ouvert le {{ $litige->date_ouverture->format('d/m/Y H:i') }}
                        @if($litige->date_resolution)· Résolu le {{ $litige->date_resolution->format('d/m/Y') }}@endif
                    </p>
                    <div class="row mt-3">
                        <div class="col-md-6"><strong>Client :</strong><br>@if($litige->user){{ $litige->user->nom }} {{ $litige->user->prenoms }}@elseif($litige->reservation){{ $litige->reservation->nom }} {{ $litige->reservation->prenoms }}@else—@endif @if($litige->reservation)<br><small>{{ $litige->reservation->email }} · {{ $litige->reservation->telephone }}</small>@endif</div>
                        <div class="col-md-6"><strong>Réservation :</strong><br>@if($litige->reservation){{ $litige->reservation->objet->nom ?? '' }} #{{ $litige->reservation->id }}<br><small>{{ $litige->reservation->date_debut->format('d/m/Y') }} - {{ $litige->reservation->date_fin->format('d/m/Y') }}</small>@else—@endif</div>
                    </div>
                </div>
            </div>

            <div class="proprio-section mb-4">
                <div class="proprio-section-header"><h2 class="mb-0">Conversation ({{ $litige->messages->count() }})</h2></div>
                <div class="p-4">
                    @forelse($litige->messages as $message)
                        <div class="message-item message-{{ $message->auteur_type }}">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="message-author">@if($message->auteur_type == 'user')<i class="fas fa-user"></i> Client @else<i class="fas fa-user-shield"></i> Vous @endif</span>
                                <span class="message-date">{{ $message->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div>{{ $message->message }}</div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Aucun message.</p>
                    @endforelse
                </div>
            </div>

            @if($litige->statut != 'ferme')
                <div class="proprio-section">
                    <div class="proprio-section-header"><h2 class="mb-0">Actions</h2></div>
                    <div class="p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="mb-2">Répondre</h6>
                                <form action="{{ route('public.user.proprietaire.litiges.addMessage', $litige) }}" method="POST">
                                    @csrf
                                    <textarea name="message" class="form-control form-control-sm mb-2 @error('message') is-invalid @enderror" rows="3" placeholder="Votre message..." required>{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-paper-plane"></i> Envoyer</button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-2">Statut</h6>
                                <form action="{{ route('public.user.proprietaire.litiges.updateStatut', $litige) }}" method="POST" class="mb-2">
                                    @csrf
                                    @method('PATCH')
                                    <div class="input-group input-group-sm">
                                        <select name="statut" class="form-select"><option value="ouvert" {{ $litige->statut == 'ouvert' ? 'selected' : '' }}>Ouvert</option><option value="en_cours" {{ $litige->statut == 'en_cours' ? 'selected' : '' }}>En cours</option><option value="resolu" {{ $litige->statut == 'resolu' ? 'selected' : '' }}>Résolu</option><option value="ferme" {{ $litige->statut == 'ferme' ? 'selected' : '' }}>Fermé</option></select>
                                        <button type="submit" class="btn btn-warning btn-sm">Mettre à jour</button>
                                    </div>
                                </form>
                                <form action="{{ route('public.user.proprietaire.litiges.resoudre', $litige) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-check-circle"></i> Marquer résolu</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info">Ce litige est fermé.</div>
            @endif
        </main>
    </div>
</div>
@endsection
