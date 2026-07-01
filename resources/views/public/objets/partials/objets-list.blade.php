@if($objets->count() > 0)
    @foreach($objets as $objet)
        <div class="objet-card" data-objet-id="{{ $objet->id }}">
            <div class="availability-badge">
                <i class="fas fa-check-circle"></i> Disponible
            </div>
            <input type="checkbox"
                   name="objets[]"
                   value="{{ $objet->id }}"
                   id="objet_{{ $objet->id }}"
                   class="objet-checkbox"
                   onchange="updateSelection()">
            @php
                // Déterminer quelle image utiliser
                $imageToUse = $objet->image;
                if (!$imageToUse && $objet->type === 'service' && $objet->categorie && $objet->categorie->image) {
                    $imageToUse = $objet->categorie->image;
                }
            @endphp
            @if($imageToUse)
                <div style="position: relative; display: block;">
                    <img src="/{{$imageToUse}}"
                         alt="{{ $objet->nom }}"
                         class="objet-image">
                    @if(isset($objet->nombre_avis) && $objet->nombre_avis > 0)
                        <div class="objet-rating-badge">
                            <span class="rating-star">★</span>
                            <span class="rating-score">{{ number_format($objet->note_moyenne ?? 0, 1) }}/5</span>
                            <span class="rating-count">({{ $objet->nombre_avis }})</span>
                        </div>
                    @endif
                </div>
            @else
                <div class="objet-image" style="display: flex; align-items: center; justify-content: center; color: #cbd5e0; position: relative;">
                    <i class="fas fa-image fa-3x"></i>
                    @if(isset($objet->nombre_avis) && $objet->nombre_avis > 0)
                        <div class="objet-rating-badge">
                            <span class="rating-star">★</span>
                            <span class="rating-score">{{ number_format($objet->note_moyenne ?? 0, 1) }}/5</span>
                            <span class="rating-count">({{ $objet->nombre_avis }})</span>
                        </div>
                    @endif
                </div>
            @endif
            <div class="objet-card-body">
                <div class="objet-categorie">{{ $objet->categorie ? $objet->categorie->nom : 'Sans catégorie' }}</div>
                <h3 class="objet-nom">{{ $objet->nom }}</h3>
                <div class="objet-prix">
                    {{ number_format($objet->prix_location, 0) }} <span class="objet-prix-label">XOF/jour</span>
                </div>
                <a href="{{ route('public.objets.show', $objet) }}" class="btn btn-primary" style="width: 100%;">
                    Voir les détails
                </a>
            </div>
        </div>
    @endforeach
@else
    <div class="empty-state" style="grid-column: 1 / -1;">
        <i class="fas fa-box-open"></i>
        <h3>Aucun objet disponible</h3>
        <p>Aucun objet ne correspond à vos critères de recherche.</p>
    </div>
@endif

