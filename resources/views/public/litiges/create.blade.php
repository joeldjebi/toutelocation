@extends('public.layouts.app')

@section('title', 'Créer un litige')

@push('styles')
<style>
    .create-litige-container {
        max-width: 900px;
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
    .reservation-list {
        display: grid;
        gap: 1rem;
        margin-top: 1rem;
    }
    .reservation-item {
        background: white;
        padding: 1rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.2s;
    }
    .reservation-item:hover {
        border-color: #667eea;
        box-shadow: 0 2px 4px rgba(102, 126, 234, 0.1);
    }
    .reservation-item.selected {
        border-color: #667eea;
        background: #f0f4ff;
    }
    .photo-upload-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .photo-upload-item {
        border: 2px dashed #cbd5e0;
        border-radius: 8px;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.2s;
        background: #f7fafc;
    }
    .photo-upload-item:hover {
        border-color: #667eea;
        background: #f0f4ff;
    }
    .photo-upload-item.has-image {
        border-color: #48bb78;
        background: #f0fff4;
    }
    .photo-preview {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 0.5rem;
        display: none;
    }
    .photo-preview.show {
        display: block;
    }
    .photo-upload-label {
        cursor: pointer;
        display: block;
    }
    .photo-upload-input {
        display: none;
    }
    .photo-remove-btn {
        margin-top: 0.5rem;
        display: none;
    }
    .photo-remove-btn.show {
        display: inline-block;
    }
    @media (max-width: 768px) {
        .photo-upload-container {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="create-litige-container">
        <a href="{{ route('public.litiges.index') }}" class="btn btn-secondary" style="margin-bottom: 2rem;">
            <i class="fas fa-arrow-left"></i> Retour
        </a>

        <h1 style="color: #2d3748; margin-bottom: 2rem;"><i class="fas fa-exclamation-triangle"></i> Créer un litige</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(isset($reservation))
            {{-- Formulaire avec réservation pré-sélectionnée --}}
            <div class="reservation-card">
                <h3 style="margin: 0 0 1rem 0; color: #2d3748;">Réservation concernée</h3>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <div style="flex: 1;">
                        <strong>{{ $reservation->objet->nom }}</strong>
                        <div style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem;">
                            Réservation #{{ $reservation->id }} • 
                            {{ $reservation->date_debut->format('d/m/Y') }} - {{ $reservation->date_fin->format('d/m/Y') }}
                        </div>
                        @if($reservation->objet->admin)
                            <div style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem;">
                                Propriétaire : {{ $reservation->objet->admin->nom }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-card">
                <form action="{{ route('public.litiges.store') }}" method="POST" enctype="multipart/form-data" id="litigeForm">
                    @csrf
                    <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">

                    <div class="form-group">
                        <label class="form-label">Sujet du litige *</label>
                        <input type="text"
                               name="sujet"
                               class="form-control @error('sujet') is-invalid @enderror"
                               value="{{ old('sujet') }}"
                               placeholder="Ex: Objet endommagé, caution non restituée..."
                               required>
                        @error('sujet')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description détaillée *</label>
                        <textarea name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="6"
                                  placeholder="Décrivez en détail le problème rencontré..."
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <small style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                            Minimum 10 caractères. Soyez aussi précis que possible.
                        </small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Photos (2 obligatoires) *</label>
                        <div class="photo-upload-container">
                            <div class="photo-upload-item" id="photoItem1">
                                <img id="preview1" class="photo-preview" alt="Aperçu photo 1">
                                <label for="photo1" class="photo-upload-label">
                                    <i class="fas fa-camera fa-2x" style="color: #cbd5e0; margin-bottom: 0.5rem;"></i>
                                    <div style="color: #718096; font-size: 0.875rem;">Photo 1</div>
                                    <div style="color: #a0aec0; font-size: 0.75rem; margin-top: 0.25rem;">Cliquez pour ajouter</div>
                                </label>
                                <input type="file" 
                                       name="photos[]" 
                                       id="photo1" 
                                       class="photo-upload-input" 
                                       accept="image/*"
                                       required>
                                <button type="button" class="btn btn-sm btn-danger photo-remove-btn" onclick="removePhoto(1)">
                                    <i class="fas fa-times"></i> Retirer
                                </button>
                            </div>
                            <div class="photo-upload-item" id="photoItem2">
                                <img id="preview2" class="photo-preview" alt="Aperçu photo 2">
                                <label for="photo2" class="photo-upload-label">
                                    <i class="fas fa-camera fa-2x" style="color: #cbd5e0; margin-bottom: 0.5rem;"></i>
                                    <div style="color: #718096; font-size: 0.875rem;">Photo 2</div>
                                    <div style="color: #a0aec0; font-size: 0.75rem; margin-top: 0.25rem;">Cliquez pour ajouter</div>
                                </label>
                                <input type="file" 
                                       name="photos[]" 
                                       id="photo2" 
                                       class="photo-upload-input" 
                                       accept="image/*"
                                       required>
                                <button type="button" class="btn btn-sm btn-danger photo-remove-btn" onclick="removePhoto(2)">
                                    <i class="fas fa-times"></i> Retirer
                                </button>
                            </div>
                        </div>
                        @error('photos')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        @error('photos.*')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <small style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                            <i class="fas fa-info-circle"></i> Vous devez ajouter exactement 2 photos (JPEG, PNG, JPG ou GIF, max 5 Mo chacune).
                        </small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Priorité *</label>
                        <select name="priorite" class="form-control @error('priorite') is-invalid @enderror" required>
                            <option value="">Sélectionnez une priorité</option>
                            <option value="basse" {{ old('priorite') == 'basse' ? 'selected' : '' }}>Basse</option>
                            <option value="moyenne" {{ old('priorite') == 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                            <option value="haute" {{ old('priorite') == 'haute' ? 'selected' : '' }}>Haute</option>
                            <option value="urgente" {{ old('priorite') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                        </select>
                        @error('priorite')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <small style="color: #718096; font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                            Choisissez la priorité selon l'urgence de votre problème.
                        </small>
                    </div>

                    <div style="margin-top: 2rem;">
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.125rem;">
                            <i class="fas fa-paper-plane"></i> Créer le litige
                        </button>
                    </div>
                </form>
            </div>
        @else
            {{-- Liste des réservations disponibles --}}
            <div class="form-card">
                <h2 style="margin: 0 0 1.5rem 0; color: #2d3748;">Sélectionnez une réservation</h2>
                <p style="color: #718096; margin-bottom: 1.5rem;">
                    Choisissez la réservation pour laquelle vous souhaitez créer un litige.
                </p>

                @if($reservations->count() > 0)
                    <div class="reservation-list">
                        @foreach($reservations as $reservation)
                            <a href="{{ route('public.litiges.create', ['reservation_id' => $reservation->id]) }}" 
                               style="text-decoration: none;">
                                <div class="reservation-item">
                                    <div style="display: flex; justify-content: space-between; align-items: start;">
                                        <div>
                                            <strong style="color: #2d3748;">{{ $reservation->objet->nom }}</strong>
                                            <div style="color: #718096; font-size: 0.875rem; margin-top: 0.5rem;">
                                                <div><i class="fas fa-calendar"></i> Réservation #{{ $reservation->id }}</div>
                                                <div style="margin-top: 0.25rem;">
                                                    <i class="fas fa-clock"></i> 
                                                    {{ $reservation->date_debut->format('d/m/Y') }} - {{ $reservation->date_fin->format('d/m/Y') }}
                                                </div>
                                                @if($reservation->objet->admin)
                                                    <div style="margin-top: 0.25rem;">
                                                        <i class="fas fa-user"></i> {{ $reservation->objet->admin->nom }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <i class="fas fa-chevron-right" style="color: #cbd5e0;"></i>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div style="margin-top: 2rem; text-align: center;">
                        {{ $reservations->links('pagination::bootstrap-4') }}
                    </div>
                @else
                    <div style="text-align: center; padding: 3rem; color: #718096;">
                        <i class="fas fa-calendar-times fa-3x" style="margin-bottom: 1rem; opacity: 0.5;"></i>
                        <p>Aucune réservation disponible pour créer un litige.</p>
                        <p style="font-size: 0.875rem; margin-top: 0.5rem;">
                            Vous devez avoir au moins une réservation pour créer un litige.
                        </p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function setupPhotoPreview(inputId, previewId, itemId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        const item = document.getElementById(itemId);
        const removeBtn = item.querySelector('.photo-remove-btn');

        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.add('show');
                    item.classList.add('has-image');
                    removeBtn.classList.add('show');
                    item.querySelector('.photo-upload-label').style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function removePhoto(num) {
        const input = document.getElementById('photo' + num);
        const preview = document.getElementById('preview' + num);
        const item = document.getElementById('photoItem' + num);
        const removeBtn = item.querySelector('.photo-remove-btn');
        const label = item.querySelector('.photo-upload-label');

        input.value = '';
        preview.src = '';
        preview.classList.remove('show');
        item.classList.remove('has-image');
        removeBtn.classList.remove('show');
        label.style.display = 'block';
    }

    // Initialiser les prévisualisations
    setupPhotoPreview('photo1', 'preview1', 'photoItem1');
    setupPhotoPreview('photo2', 'preview2', 'photoItem2');

    // Validation avant soumission
    document.getElementById('litigeForm').addEventListener('submit', function(e) {
        const photo1 = document.getElementById('photo1').files.length;
        const photo2 = document.getElementById('photo2').files.length;

        if (photo1 === 0 || photo2 === 0) {
            e.preventDefault();
            alert('Vous devez ajouter exactement 2 photos pour créer un litige.');
            return false;
        }
    });
</script>
@endpush
@endsection

