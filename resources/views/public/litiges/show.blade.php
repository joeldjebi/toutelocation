@extends('public.layouts.app')

@section('title', 'Détails du litige')

@push('styles')
<style>
    .litige-detail-container {
        max-width: 1000px;
        margin: 0 auto;
    }
    .litige-header-card {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    .litige-info-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    .messages-container {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    .message-item {
        padding: 1.5rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        border-left: 4px solid;
    }
    .message-user {
        background: #f0f4ff;
        border-left-color: #667eea;
    }
    .message-admin {
        background: #fff7ed;
        border-left-color: #f59e0b;
    }
    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }
    .message-author {
        font-weight: 600;
        color: #2d3748;
    }
    .message-date {
        color: #718096;
        font-size: 0.875rem;
    }
    .message-content {
        color: #4a5568;
        line-height: 1.6;
    }
    .badge-statut {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .badge-ouvert {
        background: #dbeafe;
        color: #1e40af;
    }
    .badge-en_cours {
        background: #fef3c7;
        color: #92400e;
    }
    .badge-resolu {
        background: #d1fae5;
        color: #065f46;
    }
    .badge-ferme {
        background: #e5e7eb;
        color: #374151;
    }
    .badge-priorite {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 0.5rem;
    }
    .badge-urgente {
        background: #fee2e2;
        color: #991b1b;
    }
    .badge-haute {
        background: #fed7aa;
        color: #c2410c;
    }
    .badge-moyenne {
        background: #fef3c7;
        color: #92400e;
    }
    .badge-basse {
        background: #e5e7eb;
        color: #6b7280;
    }
    .form-message {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .photos-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }
    .photo-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        cursor: pointer;
        transition: transform 0.2s;
    }
    .photo-item:hover {
        transform: scale(1.05);
    }
    .photo-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .photo-modal {
        display: none;
        position: fixed;
        z-index: 2000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.9);
        justify-content: center;
        align-items: center;
    }
    .photo-modal.show {
        display: flex;
    }
    .photo-modal-content {
        max-width: 90%;
        max-height: 90%;
    }
    .photo-modal-content img {
        width: 100%;
        height: auto;
        border-radius: 8px;
    }
    .photo-modal-close {
        position: absolute;
        top: 20px;
        right: 30px;
        color: white;
        font-size: 2rem;
        font-weight: bold;
        cursor: pointer;
    }
</style>
@endpush


@section('content')
<div class="container">
    <div class="litige-detail-container">
        <a href="{{ route('public.litiges.index') }}" class="btn btn-secondary" style="margin-bottom: 2rem;">
            <i class="fas fa-arrow-left"></i> Retour
        </a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- En-tête du litige --}}
        <div class="litige-header-card">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                <div>
                    <h1 style="margin: 0; color: #2d3748;">{{ $litige->sujet }}</h1>
                    <div style="margin-top: 0.5rem; display: flex; align-items: center; gap: 1rem;">
                        <span class="badge-statut badge-{{ $litige->statut }}">
                            @if($litige->statut == 'ouvert')
                                <i class="fas fa-folder-open"></i> Ouvert
                            @elseif($litige->statut == 'en_cours')
                                <i class="fas fa-spinner"></i> En cours
                            @elseif($litige->statut == 'resolu')
                                <i class="fas fa-check-circle"></i> Résolu
                            @else
                                <i class="fas fa-lock"></i> Fermé
                            @endif
                        </span>
                        <span class="badge-priorite badge-{{ $litige->priorite }}">
                            @if($litige->priorite == 'urgente')
                                <i class="fas fa-exclamation"></i> Urgente
                            @elseif($litige->priorite == 'haute')
                                <i class="fas fa-arrow-up"></i> Haute
                            @elseif($litige->priorite == 'moyenne')
                                <i class="fas fa-minus"></i> Moyenne
                            @else
                                <i class="fas fa-arrow-down"></i> Basse
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <div style="padding: 1rem; background: #f7fafc; border-radius: 8px; margin-top: 1rem;">
                <strong style="color: #2d3748;">Description :</strong>
                <p style="margin: 0.5rem 0 0 0; color: #4a5568; line-height: 1.6;">{{ $litige->description }}</p>
            </div>

            @if($litige->photos && count($litige->photos) > 0)
                <div style="margin-top: 1.5rem;">
                    <strong style="color: #2d3748; display: block; margin-bottom: 1rem;">Photos du litige :</strong>
                    <div class="photos-container">
                        @foreach($litige->photos as $index => $photo)
                            <div class="photo-item" onclick="openPhotoModal('{{ asset('storage/' . $photo) }}')">
                                <img src="{{ asset('storage/' . $photo) }}" alt="Photo {{ $index + 1 }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Informations de la réservation --}}
        @if($litige->reservation)
            <div class="litige-info-card">
                <h3 style="margin: 0 0 1rem 0; color: #2d3748;">Informations de la réservation</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <div>
                        <strong style="color: #718096; font-size: 0.875rem;">Objet</strong>
                        <div style="color: #2d3748; margin-top: 0.25rem;">{{ $litige->reservation->objet->nom }}</div>
                    </div>
                    <div>
                        <strong style="color: #718096; font-size: 0.875rem;">Réservation</strong>
                        <div style="color: #2d3748; margin-top: 0.25rem;">#{{ $litige->reservation->id }}</div>
                    </div>
                    <div>
                        <strong style="color: #718096; font-size: 0.875rem;">Période</strong>
                        <div style="color: #2d3748; margin-top: 0.25rem;">
                            {{ $litige->reservation->date_debut->format('d/m/Y') }} - {{ $litige->reservation->date_fin->format('d/m/Y') }}
                        </div>
                    </div>
                    @if($litige->reservation->objet->admin)
                        <div>
                            <strong style="color: #718096; font-size: 0.875rem;">Propriétaire</strong>
                            <div style="color: #2d3748; margin-top: 0.25rem;">{{ $litige->reservation->objet->admin->nom }}</div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Messages --}}
        <div class="messages-container">
            <h3 style="margin: 0 0 1.5rem 0; color: #2d3748;">
                <i class="fas fa-comments"></i> Conversation ({{ $litige->messages->count() }} message(s))
            </h3>

            @if($litige->messages->count() > 0)
                @foreach($litige->messages as $message)
                    <div class="message-item message-{{ $message->auteur_type }}">
                        <div class="message-header">
                            <div class="message-author">
                                @if($message->auteur_type == 'user')
                                    <i class="fas fa-user"></i> Vous
                                @else
                                    <i class="fas fa-user-shield"></i> {{ $litige->admin->nom ?? 'Administrateur' }}
                                @endif
                            </div>
                            <div class="message-date">
                                {{ $message->created_at->format('d/m/Y à H:i') }}
                            </div>
                        </div>
                        <div class="message-content">
                            {{ $message->message }}
                        </div>
                    </div>
                @endforeach
            @else
                <div style="text-align: center; padding: 2rem; color: #718096;">
                    <i class="fas fa-comment-slash fa-2x" style="margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p>Aucun message pour le moment.</p>
                </div>
            @endif
        </div>

        {{-- Formulaire d'ajout de message --}}
        @if($litige->statut != 'ferme')
            <div class="form-message">
                <h3 style="margin: 0 0 1rem 0; color: #2d3748;">Ajouter un message</h3>
                <form action="{{ route('public.litiges.addMessage', $litige) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <textarea name="message"
                                  class="form-control @error('message') is-invalid @enderror"
                                  rows="4"
                                  placeholder="Écrivez votre message..."
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Envoyer
                    </button>
                </form>
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Ce litige est fermé. Vous ne pouvez plus ajouter de messages.
            </div>
        @endif
    </div>
</div>

{{-- Modal pour afficher les photos en grand --}}
<div class="photo-modal" id="photoModal" onclick="closePhotoModal()">
    <span class="photo-modal-close" onclick="closePhotoModal()">&times;</span>
    <div class="photo-modal-content">
        <img id="modalPhoto" src="" alt="Photo">
    </div>
</div>

@push('scripts')
<script>
    function openPhotoModal(photoSrc) {
        document.getElementById('modalPhoto').src = photoSrc;
        document.getElementById('photoModal').classList.add('show');
    }

    function closePhotoModal() {
        document.getElementById('photoModal').classList.remove('show');
    }

    // Fermer avec la touche Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePhotoModal();
        }
    });
</script>
@endpush
@endsection

