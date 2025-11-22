@extends('public.layouts.app')

@section('title', 'Catalogue d\'objets à louer')

@push('styles')
<style>
    .hero {
        background: #d71514;
        color: white;
        padding: 5rem 0;
        margin-bottom: 3rem;
    }
    .hero-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
        text-align: center;
    }
    .hero h1 {
        font-size: 2.75rem;
        margin-bottom: 1rem;
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .hero p {
        font-size: 1.25rem;
        opacity: 0.95;
        font-weight: 300;
    }
    .filters {
        background: white;
        padding: 2.5rem;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        margin-bottom: 2.5rem;
        border: 1px solid #f0f0f0;
    }
    .filters-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 1.25rem;
        align-items: end;
    }
    .form-group label {
        font-weight: 500;
        color: #2d3748;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    .form-control {
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.2s;
    }
    .form-control:focus {
        border-color: #d71514;
        box-shadow: 0 0 0 3px rgba(215, 21, 20, 0.1);
        outline: none;
    }
    @media (max-width: 768px) {
        .filters-row {
            grid-template-columns: 1fr;
        }
        .hero {
            padding: 3rem 0;
        }
        .hero h1 {
            font-size: 2rem;
        }
        .hero p {
            font-size: 1.1rem;
        }
    }
    .objets-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }
    .objet-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #f0f0f0;
        position: relative;
    }
    .objet-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        border-color: #e2e8f0;
    }
    .objet-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
        background: #f7fafc;
        transition: transform 0.3s;
    }
    .objet-card:hover .objet-image {
        transform: scale(1.05);
    }
    .objet-card-body {
        padding: 1.75rem;
    }
    .objet-categorie {
        font-size: 0.8125rem;
        color: #718096;
        margin-bottom: 0.625rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .objet-nom {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.875rem;
        line-height: 1.4;
    }
    .objet-prix {
        font-size: 1.625rem;
        font-weight: 700;
        color: #d71514;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
    }
    .objet-prix-label {
        font-size: 0.875rem;
        font-weight: 400;
        color: #718096;
    }
    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        color: #718096;
    }
    .empty-state i {
        font-size: 4.5rem;
        margin-bottom: 1.5rem;
        opacity: 0.4;
        color: #cbd5e0;
    }
    .empty-state h3 {
        font-size: 1.5rem;
        margin-bottom: 0.75rem;
        color: #2d3748;
    }
    .pagination-wrapper {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin-top: 3rem;
        padding: 2.5rem 0;
    }
    .pagination .page-item.active .page-link {
        background-color: #d71514;
        border-color: #d71514;
        color: white;
    }
    .pagination .page-link {
        color: #4a5568;
        border-color: #e2e8f0;
        padding: 0.5rem 0.75rem;
        transition: all 0.2s;
    }
    .pagination .page-link:hover {
        background-color: #f7fafc;
        border-color: #d71514;
        color: #d71514;
    }
    .pagination-info {
        text-align: center;
        color: #718096;
        font-size: 0.875rem;
        margin-top: 1.25rem;
        font-weight: 400;
    }
    .objet-card.selected {
        border: 2px solid #d71514;
        box-shadow: 0 4px 20px rgba(215, 21, 20, 0.25);
    }
    .objet-checkbox {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 28px;
        height: 28px;
        cursor: pointer;
        z-index: 10;
        accent-color: #d71514;
        border-radius: 6px;
    }
    .selection-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: white;
        padding: 1.25rem 2rem;
        box-shadow: 0 -4px 16px rgba(0,0,0,0.12);
        display: none;
        z-index: 1000;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid #e2e8f0;
    }
    .selection-bar.active {
        display: flex;
        animation: slideUp 0.3s ease-out;
    }
    @keyframes slideUp {
        from {
            transform: translateY(100%);
        }
        to {
            transform: translateY(0);
        }
    }
    .selection-count {
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
    }
    .selection-count span {
        color: #d71514;
        font-weight: 700;
    }
    @media (max-width: 768px) {
        .selection-bar {
            flex-direction: column;
            gap: 1rem;
            padding: 1.25rem;
        }
        .selection-bar .btn {
            width: 100%;
        }
        .objets-grid {
            gap: 1.5rem;
        }
    }
    .btn-primary {
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    /* Section Comment ça marche */
    .how-it-works {
        background: #f7fafc;
    }
    .how-it-works-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }
    .how-it-works h2 {
        text-align: center;
        font-size: 2.25rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 1rem;
    }
    .how-it-works p.subtitle {
        text-align: center;
        font-size: 1.125rem;
        color: #718096;
        margin-bottom: 3rem;
    }
    .steps-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    .step-card {
        background: white;
        padding: 2rem;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border: 1px solid #f0f0f0;
    }
    .step-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    .step-number {
        width: 60px;
        height: 60px;
        background: #d71514;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0 auto 1.5rem;
    }
    .step-card h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.75rem;
    }
    .step-card p {
        color: #718096;
        line-height: 1.6;
        font-size: 0.9375rem;
    }
    .step-icon {
        font-size: 2.5rem;
        color: #d71514;
        margin-bottom: 1rem;
    }
    /* Section Publicité */
    .ad-banner {
        background: #d71514;
        color: white;
        padding: 3rem 2rem;
        border-radius: 16px;
        margin: 3rem 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .ad-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.3; }
    }
    .ad-banner-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: 0 auto;
    }
    .ad-banner h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    .ad-banner p {
        font-size: 1.125rem;
        opacity: 0.95;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }
    .ad-banner .btn {
        background: white;
        color: #d71514;
        font-weight: 600;
        padding: 0.875rem 2rem;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .ad-banner .btn:hover {
        background: #f7fafc;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    @media (max-width: 768px) {
        .how-it-works {
            padding: 3rem 0;
        }
        .how-it-works h2 {
            font-size: 1.75rem;
        }
        .steps-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .ad-banner {
            padding: 2rem 1.5rem;
        }
        .ad-banner h3 {
            font-size: 1.5rem;
        }
        .ad-banner p {
            font-size: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="hero">
    <div class="hero-content">
        <h1>Louez ce dont vous avez besoin</h1>
        <p>Découvrez notre catalogue d'objets disponibles à la location</p>
    </div>
</div>

<!-- Section Comment ça marche -->
<div class="how-it-works">
    <div class="how-it-works-content">
        <h2>Comment ça marche ?</h2>
        <p class="subtitle">Trois étapes simples pour louer l'objet dont vous avez besoin</p>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>Recherchez</h3>
                <p>Parcourez notre catalogue et trouvez l'objet qui correspond à vos besoins</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3>Réservez</h3>
                <p>Choisissez vos dates de location et confirmez votre réservation en quelques clics</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>Récupérez</h3>
                <p>Récupérez votre objet et profitez-en pendant toute la durée de votre location</p>
            </div>
        </div>
    </div>
</div>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="filters">
        <form method="GET" action="{{ route('public.objets.index') }}">
            <div class="filters-row">
                <div class="form-group">
                    <label class="form-label">Rechercher</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Nom de l'objet..."
                           value="{{ request('search') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Catégorie</label>
                    <select name="categorie_id" class="form-control">
                        <option value="">Toutes</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->nom }} ({{ $categorie->objets_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Prix max (XOF)</label>
                    <input type="number"
                           name="prix_max"
                           class="form-control"
                           placeholder="Prix maximum"
                           value="{{ request('prix_max') }}"
                           step="1">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                </div>
            </div>
            @if(request()->anyFilled(['search', 'categorie_id', 'prix_max']))
                <div class="mt-2">
                    <a href="{{ route('public.objets.index') }}" class="btn btn-secondary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                        <i class="fas fa-times"></i> Réinitialiser
                    </a>
                </div>
            @endif
        </form>
    </div>

    <!-- Bannière publicitaire -->
    <div class="ad-banner">
        <div class="ad-banner-content">
            <h3>Devenez loueur et gagnez de l'argent</h3>
            <p>Vous avez des objets inutilisés ? Mettez-les en location et générez des revenus supplémentaires. Rejoignez notre communauté de loueurs dès aujourd'hui !</p>
            <a href="{{ route('admin.register') }}" class="btn">Devenir loueur</a>
        </div>
    </div>

    @if($objets->count() > 0)
        <form id="selectionForm" method="GET" action="{{ route('public.objets.reservation.multiple') }}">
            <!-- Champ caché pour stocker tous les IDs sélectionnés (y compris ceux des autres pages) -->
            <div id="hiddenSelectedIds"></div>
            <div id="objets-list" class="objets-grid">
                @foreach($objets as $objet)
                    <div class="objet-card" data-objet-id="{{ $objet->id }}">
                        <input type="checkbox"
                               name="objets[]"
                               value="{{ $objet->id }}"
                               id="objet_{{ $objet->id }}"
                               class="objet-checkbox"
                               onchange="updateSelection()">
                        @if($objet->image)
                            <img src="{{ asset('storage/' . $objet->image) }}"
                                 alt="{{ $objet->nom }}"
                                 class="objet-image">
                        @else
                            <div class="objet-image" style="display: flex; align-items: center; justify-content: center; color: #cbd5e0;">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        @endif
                    <div class="objet-card-body">
                        <div class="objet-categorie">{{ $objet->categorie ? $objet->categorie->nom : 'Sans catégorie' }}</div>
                        <h3 class="objet-nom">{{ $objet->nom }}</h3>
                        @if(isset($objet->nombre_avis) && $objet->nombre_avis > 0)
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; padding: 0.5rem 0.75rem; background: #fef3c7; border-radius: 8px; width: fit-content;">
                                <span style="color: #f59e0b; font-size: 1rem;">★</span>
                                <strong style="color: #92400e; font-size: 0.875rem; font-weight: 600;">{{ number_format($objet->note_moyenne ?? 0, 1) }}/5</strong>
                                <span style="color: #92400e; font-size: 0.75rem;">({{ $objet->nombre_avis }} avis)</span>
                            </div>
                        @endif
                        <div class="objet-prix">
                            {{ number_format($objet->prix_location, 0) }} <span class="objet-prix-label">XOF/jour</span>
                        </div>
                        <a href="{{ route('public.objets.show', $objet) }}" class="btn btn-primary" style="width: 100%;">
                            Voir les détails
                        </a>
                    </div>
                    </div>
                @endforeach
            </div>
        </form>

        <div class="selection-bar" id="selectionBar">
            <div class="selection-count">
                <span id="selectionCount">0</span> objet(s) sélectionné(s)
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="button" class="btn btn-secondary" onclick="clearAllSelections();" style="white-space: nowrap;">
                    <i class="fas fa-times"></i> Tout effacer
                </button>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('selectionForm').submit();">
                    <i class="fas fa-calendar-check"></i> Réserver la sélection
                </button>
            </div>
        </div>

        <div class="pagination-wrapper">
            {{ $objets->appends(request()->query())->links('pagination::bootstrap-4') }}
            @if($objets->total() > 0)
                <div class="pagination-info">
                    Affichage de {{ $objets->firstItem() }} à {{ $objets->lastItem() }} sur {{ $objets->total() }} objet(s)
                </div>
            @endif
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h3>Aucun objet disponible</h3>
            <p>Aucun objet ne correspond à vos critères de recherche.</p>
        </div>
    @endif
</div>

@push('scripts')
<script>
    const STORAGE_KEY = 'selected_objets_ids';

    // Fonction pour sauvegarder les sélections dans localStorage
    function saveSelection() {
        // Récupérer les IDs déjà sauvegardés
        const savedIds = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');

        // Mettre à jour avec les checkboxes de la page actuelle
        document.querySelectorAll('.objet-checkbox').forEach(checkbox => {
            const id = checkbox.value;
            const index = savedIds.indexOf(id);

            if (checkbox.checked && index === -1) {
                // Ajouter l'ID s'il est coché et n'est pas déjà dans la liste
                savedIds.push(id);
            } else if (!checkbox.checked && index !== -1) {
                // Retirer l'ID s'il n'est pas coché mais est dans la liste
                savedIds.splice(index, 1);
            }
        });

        // Sauvegarder la liste mise à jour
        localStorage.setItem(STORAGE_KEY, JSON.stringify(savedIds));
        updateHiddenFields();
    }

    // Fonction pour mettre à jour les champs cachés avec tous les IDs sélectionnés
    function updateHiddenFields() {
        const savedIds = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        const hiddenContainer = document.getElementById('hiddenSelectedIds');
        if (hiddenContainer) {
            // Supprimer les anciens champs
            hiddenContainer.innerHTML = '';
            // Ajouter un champ hidden pour chaque ID sélectionné
            savedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'objets[]';
                input.value = id;
                hiddenContainer.appendChild(input);
            });
        }
    }

    // Fonction pour restaurer les sélections depuis localStorage
    function restoreSelection() {
        const savedIds = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        savedIds.forEach(id => {
            const checkbox = document.querySelector(`.objet-checkbox[value="${id}"]`);
            if (checkbox) {
                checkbox.checked = true;
                checkbox.closest('.objet-card').classList.add('selected');
            }
        });
        updateSelection();
    }

    function updateSelection() {
        // Sauvegarder les sélections
        saveSelection();

        // Récupérer le nombre total d'objets sélectionnés (depuis localStorage)
        const savedIds = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        const totalCount = savedIds.length;

        const selectionBar = document.getElementById('selectionBar');
        const selectionCount = document.getElementById('selectionCount');

        selectionCount.textContent = totalCount;

        // Mettre à jour l'affichage visuel des cartes sur la page actuelle
        const checkboxes = document.querySelectorAll('.objet-checkbox');
        checkboxes.forEach(checkbox => {
            const card = checkbox.closest('.objet-card');
            if (checkbox.checked) {
                card.classList.add('selected');
            } else {
                card.classList.remove('selected');
            }
        });

        if (totalCount > 0) {
            selectionBar.classList.add('active');
        } else {
            selectionBar.classList.remove('active');
        }
    }

    // Restaurer les sélections au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        restoreSelection();
        updateHiddenFields();

        // Si on vient d'une pagination, scroller vers la liste des objets
        if (sessionStorage.getItem('scrollToObjets') === 'true') {
            sessionStorage.removeItem('scrollToObjets');
            setTimeout(() => {
                const objetsList = document.getElementById('objets-list');
                if (objetsList) {
                    const offsetTop = objetsList.offsetTop - 100; // 100px de marge en haut
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            }, 100);
        }
    });

    // Intercepter les clics sur les liens de pagination pour ajouter un scroll
    document.addEventListener('click', function(e) {
        const paginationLink = e.target.closest('.pagination .page-link');
        if (paginationLink && paginationLink.href && !paginationLink.classList.contains('disabled')) {
            // Stocker un flag pour indiquer qu'on vient d'un clic sur la pagination
            sessionStorage.setItem('scrollToObjets', 'true');
        }
    });

    // Empêcher la propagation du clic sur la checkbox
    document.querySelectorAll('.objet-checkbox').forEach(checkbox => {
        checkbox.addEventListener('click', function(e) {
            e.stopPropagation();
            updateSelection();
        });
    });

    // Gérer le clic sur la carte (toggle checkbox)
    document.querySelectorAll('.objet-card').forEach(card => {
        card.addEventListener('click', function(e) {
            // Ne pas déclencher si on clique sur la checkbox ou le bouton
            if (e.target.closest('.objet-checkbox') || e.target.closest('a')) {
                return;
            }
            const checkbox = this.querySelector('.objet-checkbox');
            checkbox.checked = !checkbox.checked;
            updateSelection();
        });
    });

    // Fonction pour effacer toutes les sélections
    function clearAllSelections() {
        if (confirm('Êtes-vous sûr de vouloir effacer toutes les sélections ?')) {
            localStorage.removeItem(STORAGE_KEY);
            // Décocher toutes les checkboxes de la page actuelle
            document.querySelectorAll('.objet-checkbox').forEach(checkbox => {
                checkbox.checked = false;
                checkbox.closest('.objet-card').classList.remove('selected');
            });
            updateSelection();
        }
    }

    // Nettoyer les sélections après soumission du formulaire
    document.getElementById('selectionForm')?.addEventListener('submit', function(e) {
        // S'assurer que tous les IDs sélectionnés sont inclus dans le formulaire
        updateHiddenFields();
        // Nettoyer localStorage après soumission
        setTimeout(() => {
            localStorage.removeItem(STORAGE_KEY);
        }, 100);
    });
</script>
@endpush
@endsection

