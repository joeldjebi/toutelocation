@extends('public.layouts.app')

@section('title', 'Donner votre avis')

@push('styles')
<style>
    .avis-container {
        max-width: 800px;
        margin: 0 auto;
    }
    .form-card {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    .reservation-card {
        background: #f7fafc;
        padding: 1.5rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        margin-bottom: 2rem;
    }
    .rating-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
        padding: 2rem;
        background: #f7fafc;
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }
    .stars-container {
        display: flex;
        gap: 0.5rem;
        font-size: 2.5rem;
        direction: rtl;
    }
    .star {
        color: #cbd5e0;
        cursor: pointer;
        transition: all 0.2s;
        user-select: none;
    }
    .star:hover,
    .star:hover ~ .star {
        color: #fbbf24;
    }
    .star.active {
        color: #fbbf24;
    }
    .star.active ~ .star {
        color: #fbbf24;
    }
    .rating-label {
        font-size: 1.125rem;
        font-weight: 600;
        color: #2d3748;
    }
    .rating-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #667eea;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="avis-container">
        <a href="{{ route('public.user.reservations') }}" class="btn btn-secondary" style="margin-bottom: 2rem;">
            <i class="fas fa-arrow-left"></i> Retour
        </a>

        <h1 style="color: #2d3748; margin-bottom: 2rem;"><i class="fas fa-star"></i> Donner votre avis</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="reservation-card">
            <h3 style="margin: 0 0 1rem 0; color: #2d3748;">Réservation concernée</h3>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <div style="flex: 1;">
                    <strong>{{ $reservation->objet->nom }}</strong>
                    <div style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem;">
                        Réservation #{{ $reservation->id }} • 
                        {{ $reservation->date_debut->format('d/m/Y') }} - {{ $reservation->date_fin->format('d/m/Y') }}
                    </div>
                    @if($reservation->objet->categorie)
                        <div style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem;">
                            Catégorie : {{ $reservation->objet->categorie->nom }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="form-card">
            <form action="{{ route('public.avis.store') }}" method="POST" id="avisForm">
                @csrf
                <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                <input type="hidden" name="note" id="noteInput" value="{{ old('note', 0) }}" required>

                <div class="rating-container">
                    <div class="rating-label">Notez cet objet</div>
                    <div class="stars-container" id="starsContainer">
                        <span class="star" data-rating="5">★</span>
                        <span class="star" data-rating="4">★</span>
                        <span class="star" data-rating="3">★</span>
                        <span class="star" data-rating="2">★</span>
                        <span class="star" data-rating="1">★</span>
                    </div>
                    <div class="rating-value" id="ratingValue">
                        @if(old('note'))
                            {{ old('note') }}/5
                        @else
                            Sélectionnez une note
                        @endif
                    </div>
                </div>

                @error('note')
                    <div class="text-danger" style="text-align: center; margin-bottom: 1rem;">{{ $message }}</div>
                @enderror

                <div class="form-group">
                    <label class="form-label">Votre commentaire (optionnel)</label>
                    <textarea name="commentaire"
                              class="form-control @error('commentaire') is-invalid @enderror"
                              rows="6"
                              placeholder="Partagez votre expérience avec cet objet..."
                              maxlength="1000">{{ old('commentaire') }}</textarea>
                    @error('commentaire')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    <small style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                        <span id="charCount">0</span>/1000 caractères
                    </small>
                </div>

                <div style="margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.125rem;">
                        <i class="fas fa-paper-plane"></i> Publier mon avis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const stars = document.querySelectorAll('.star');
    const noteInput = document.getElementById('noteInput');
    const ratingValue = document.getElementById('ratingValue');
    const commentaireTextarea = document.querySelector('textarea[name="commentaire"]');
    const charCount = document.getElementById('charCount');

    // Gestion des étoiles
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = parseInt(this.dataset.rating);
            noteInput.value = rating;
            updateStars(rating);
            updateRatingValue(rating);
        });

        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.dataset.rating);
            highlightStars(rating);
        });
    });

    document.getElementById('starsContainer').addEventListener('mouseleave', function() {
        const currentRating = parseInt(noteInput.value) || 0;
        updateStars(currentRating);
    });

    function updateStars(rating) {
        stars.forEach((star, index) => {
            if (5 - index <= rating) {
                star.classList.add('active');
            } else {
                star.classList.remove('active');
            }
        });
    }

    function highlightStars(rating) {
        stars.forEach((star, index) => {
            if (5 - index <= rating) {
                star.style.color = '#fbbf24';
            } else {
                star.style.color = '#cbd5e0';
            }
        });
    }

    function updateRatingValue(rating) {
        if (rating > 0) {
            ratingValue.textContent = rating + '/5';
        } else {
            ratingValue.textContent = 'Sélectionnez une note';
        }
    }

    // Compteur de caractères
    if (commentaireTextarea) {
        charCount.textContent = commentaireTextarea.value.length;
        commentaireTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
    }

    // Validation avant soumission
    document.getElementById('avisForm').addEventListener('submit', function(e) {
        const note = parseInt(noteInput.value);
        if (note < 1 || note > 5) {
            e.preventDefault();
            alert('Veuillez sélectionner une note entre 1 et 5 étoiles.');
            return false;
        }
    });

    // Initialiser avec l'ancienne valeur si présente
    @if(old('note'))
        updateStars({{ old('note') }});
        updateRatingValue({{ old('note') }});
    @endif
</script>
@endpush
@endsection

