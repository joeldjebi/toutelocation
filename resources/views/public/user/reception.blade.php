@extends('public.layouts.app')

@section('title', 'Confirmer la réception')

@push('styles')
<style>
    .reception-container { max-width: 600px; margin: 0 auto; }
    .reception-card {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .reservation-info {
        background: #f7fafc;
        padding: 1.25rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
    }
    .form-label { font-weight: 500; color: #4a5568; margin-bottom: 0.5rem; display: block; }
    .form-control { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; }
    .text-danger { font-size: 0.875rem; color: #e53e3e; margin-top: 0.25rem; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="reception-container">
        <a href="{{ route('public.user.reservations') }}" class="btn btn-secondary" style="margin-bottom: 1.5rem;">
            <i class="fas fa-arrow-left"></i> Retour
        </a>

        <h1 style="color: #2d3748; margin-bottom: 1.5rem;">
            <i class="fas fa-box-open"></i> Confirmer la réception du produit
        </h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="reservation-info">
            <strong>{{ $reservation->objet->nom }}</strong>
            <div style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem;">
                Réservation #{{ $reservation->id }} • {{ $reservation->date_debut->format('d/m/Y') }} - {{ $reservation->date_fin->format('d/m/Y') }}
            </div>
        </div>

        <div class="reception-card">
            <p style="color: #718096; margin-bottom: 1.5rem;">
                Pour un objet loué, la photo du produit reçu est <strong>obligatoire</strong>. Elle permet de constater l'état à la réception.
            </p>
            <form action="{{ route('public.user.reservations.reception.store', $reservation) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label">Photo du produit reçu *</label>
                    <input type="file"
                           name="photo_reception"
                           class="form-control @error('photo_reception') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                           required>
                    @error('photo_reception')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    <small style="color: #718096; font-size: 0.8rem;">Formats : JPEG, PNG, JPG, GIF, WebP. Max 5 Mo.</small>
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label">Commentaire (optionnel)</label>
                    <textarea name="commentaire_reception"
                              class="form-control @error('commentaire_reception') is-invalid @enderror"
                              rows="4"
                              placeholder="État du produit à la réception, remarques..."
                              maxlength="2000">{{ old('commentaire_reception') }}</textarea>
                    @error('commentaire_reception')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem;">
                    <i class="fas fa-check"></i> Confirmer la réception
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
