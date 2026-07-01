@include('admin.layouts.header')

<style>
    .stats-card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 1.5rem;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    .stat-item {
        text-align: center;
        padding: 1rem;
        background: #f8f9fc;
        border-radius: 6px;
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #4e73df;
        margin-bottom: 0.25rem;
    }
    .stat-label {
        color: #5a5c69;
        font-size: 0.875rem;
    }
    .avis-card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border-left: 4px solid #4e73df;
    }
    .avis-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 1rem;
    }
    .avis-meta {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }
    .star-rating {
        display: flex;
        gap: 0.25rem;
        font-size: 1.25rem;
    }
    .star-filled {
        color: #fbbf24;
    }
    .star-empty {
        color: #cbd5e0;
    }
    .badge-approuve {
        background-color: #1cc88a;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        font-size: 0.875rem;
    }
    .badge-en-attente {
        background-color: #f6c23e;
        color: #1f2937;
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        font-size: 0.875rem;
    }
    .filters-card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-star"></i> Avis sur mes objets et services
        </h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Statistiques --}}
    <div class="stats-card">
        <h4 style="margin-bottom: 1rem; color: #5a5c69;">Statistiques</h4>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value">{{ $stats['total'] }}</div>
                <div class="stat-label">Total avis</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" style="color: #1cc88a;">{{ $stats['approuves'] }}</div>
                <div class="stat-label">Approuvés</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" style="color: #f6c23e;">{{ $stats['en_attente'] }}</div>
                <div class="stat-label">En attente</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" style="color: #fbbf24;">{{ $stats['note_moyenne'] }}/5</div>
                <div class="stat-label">Note moyenne</div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="filters-card">
        <form method="GET" action="{{ route('admin.avis.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Objet</label>
                <select name="objet_id" class="form-control">
                    <option value="">Tous les objets</option>
                    @foreach($objets as $objet)
                        <option value="{{ $objet->id }}" {{ request('objet_id') == $objet->id ? 'selected' : '' }}>
                            {{ $objet->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Note</label>
                <select name="note" class="form-control">
                    <option value="">Toutes</option>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ request('note') == $i ? 'selected' : '' }}>
                            {{ $i }} étoile(s)
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Statut</label>
                <select name="approuve" class="form-control">
                    <option value="">Tous</option>
                    <option value="1" {{ request('approuve') == '1' ? 'selected' : '' }}>Approuvés</option>
                    <option value="0" {{ request('approuve') == '0' ? 'selected' : '' }}>En attente</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Recherche</label>
                <input type="text" name="search" class="form-control" placeholder="Rechercher dans les commentaires..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Liste des avis --}}
    @if($avis->count() > 0)
        @foreach($avis as $unAvis)
            <div class="avis-card">
                <div class="avis-header">
                    <div>
                        <h5 style="margin: 0 0 0.5rem 0; color: #2d3748;">
                            <a href="{{ route('admin.objets.show', $unAvis->objet) }}" style="color: #4e73df; text-decoration: none;">
                                {{ $unAvis->objet->nom }}
                            </a>
                        </h5>
                        <div class="avis-meta">
                            <div class="star-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="{{ $i <= $unAvis->note ? 'star-filled' : 'star-empty' }}">★</span>
                                @endfor
                            </div>
                            <span style="color: #5a5c69; font-weight: 600;">{{ $unAvis->note }}/5</span>
                            @if($unAvis->user)
                                <span style="color: #858796;">
                                    <i class="fas fa-user"></i> {{ $unAvis->user->nom }} {{ $unAvis->user->prenoms }}
                                </span>
                            @else
                                <span style="color: #858796;">
                                    <i class="fas fa-user"></i> Client anonyme
                                </span>
                            @endif
                            <span style="color: #858796;">
                                <i class="fas fa-calendar"></i> {{ $unAvis->created_at->format('d/m/Y à H:i') }}
                            </span>
                            @if($unAvis->reservation)
                                <span style="color: #858796;">
                                    <i class="fas fa-ticket-alt"></i> Réservation #{{ $unAvis->reservation->id }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div>
                        @if($unAvis->approuve)
                            <span class="badge-approuve">
                                <i class="fas fa-check"></i> Approuvé
                            </span>
                        @else
                            <span class="badge-en-attente">
                                <i class="fas fa-clock"></i> En attente
                            </span>
                        @endif
                    </div>
                </div>

                @if($unAvis->commentaire)
                    <div style="background: #f8f9fc; padding: 1rem; border-radius: 6px; margin-bottom: 1rem;">
                        <p style="margin: 0; color: #4a5568; line-height: 1.6;">{{ $unAvis->commentaire }}</p>
                    </div>
                @endif

                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <form action="{{ route('admin.avis.toggleApprouve', $unAvis) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $unAvis->approuve ? 'btn-warning' : 'btn-success' }}">
                            <i class="fas fa-{{ $unAvis->approuve ? 'times' : 'check' }}"></i>
                            {{ $unAvis->approuve ? 'Désapprouver' : 'Approuver' }}
                        </button>
                    </form>
                    <form action="{{ route('admin.avis.destroy', $unAvis) }}" method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet avis ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                    <a href="{{ route('admin.objets.show', $unAvis->objet) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-eye"></i> Voir l'objet
                    </a>
                </div>
            </div>
        @endforeach

        {{-- Pagination --}}
        <div style="margin-top: 2rem;">
            {{ $avis->links('pagination::bootstrap-4') }}
        </div>
    @else
        <div style="text-align: center; padding: 4rem 2rem; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <i class="fas fa-star fa-4x" style="color: #cbd5e0; margin-bottom: 1rem;"></i>
            <h4 style="color: #5a5c69; margin-bottom: 0.5rem;">Aucun avis trouvé</h4>
            <p style="color: #858796;">Il n'y a pas encore d'avis pour vos objets.</p>
        </div>
    @endif
</div>

@include('admin.layouts.footer')

