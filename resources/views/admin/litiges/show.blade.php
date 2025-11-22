@include('admin.layouts.header')

<style>
    .message-item {
        padding: 1.5rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        border-left: 4px solid;
    }
    .message-user {
        background: #f0f4ff;
        border-left-color: #4e73df;
    }
    .message-admin {
        background: #fff7ed;
        border-left-color: #f6c23e;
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
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
    .badge-ouvert {
        background-color: #4e73df;
        color: white;
    }
    .badge-en_cours {
        background-color: #f6c23e;
        color: #1f2937;
    }
    .badge-resolu {
        background-color: #1cc88a;
        color: white;
    }
    .badge-ferme {
        background-color: #858796;
        color: white;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Détails du litige #{{ $litige->id }}</h1>
    <a href="{{ route('admin.litiges.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul style="margin: 0; padding-left: 1.5rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

{{-- Informations du litige --}}
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Informations du litige</h6>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <h6><strong>Sujet</strong></h6>
                <p>{{ $litige->sujet }}</p>
            </div>
            <div class="col-md-6">
                <h6><strong>Statut</strong></h6>
                <span class="badge badge-statut badge-{{ $litige->statut }}">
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
                <span class="badge badge-priorite badge-{{ $litige->priorite }}" style="margin-left: 0.5rem;">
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
        <div class="row mb-3">
            <div class="col-md-12">
                <h6><strong>Description</strong></h6>
                <p class="bg-light p-3 rounded">{{ $litige->description }}</p>
            </div>
        </div>
        @if($litige->photos && count($litige->photos) > 0)
            <div class="row mb-3">
                <div class="col-md-12">
                    <h6><strong>Photos du litige</strong></h6>
                    <div class="row">
                        @foreach($litige->photos as $index => $photo)
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <img src="{{ asset('storage/' . $photo) }}" 
                                         class="card-img-top" 
                                         alt="Photo {{ $index + 1 }}"
                                         style="max-height: 300px; object-fit: cover; cursor: pointer;"
                                         onclick="window.open('{{ asset('storage/' . $photo) }}', '_blank')">
                                    <div class="card-body">
                                        <small class="text-muted">Photo {{ $index + 1 }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        <div class="row">
            <div class="col-md-6">
                <h6><strong>Client</strong></h6>
                <p>
                    @if($litige->user)
                        {{ $litige->user->nom }} {{ $litige->user->prenoms }}
                        <br><span class="badge badge-info"><i class="fas fa-user-check"></i> Compte utilisateur créé</span>
                    @elseif($litige->reservation)
                        {{ $litige->reservation->nom }} {{ $litige->reservation->prenoms }}
                    @else
                        Client inconnu
                    @endif
                    @if($litige->reservation)
                        <br><small class="text-muted">
                            <i class="fas fa-envelope"></i> {{ $litige->reservation->email }}<br>
                            <i class="fas fa-phone"></i> {{ $litige->reservation->telephone }}
                        </small>
                    @endif
                </p>
            </div>
            <div class="col-md-6">
                <h6><strong>Réservation</strong></h6>
                @if($litige->reservation)
                    <p>
                        <strong>Objet :</strong> {{ $litige->reservation->objet->nom }}<br>
                        <strong>Réservation #{{ $litige->reservation->id }}</strong><br>
                        <small class="text-muted">
                            {{ $litige->reservation->date_debut->format('d/m/Y') }} - {{ $litige->reservation->date_fin->format('d/m/Y') }}
                        </small>
                    </p>
                @endif
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <small class="text-muted">
                    <strong>Date d'ouverture :</strong> {{ $litige->date_ouverture->format('d/m/Y à H:i') }}
                    @if($litige->date_resolution)
                        <br><strong>Date de résolution :</strong> {{ $litige->date_resolution->format('d/m/Y à H:i') }}
                    @endif
                </small>
            </div>
        </div>
    </div>
</div>

{{-- Messages --}}
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Conversation ({{ $litige->messages->count() }} message(s))</h6>
    </div>
    <div class="card-body">
        @if($litige->messages->count() > 0)
            @foreach($litige->messages as $message)
                <div class="message-item message-{{ $message->auteur_type }}">
                    <div class="message-header">
                        <div class="message-author">
                            @if($message->auteur_type == 'user')
                                @if($litige->user)
                                    <i class="fas fa-user"></i> {{ $litige->user->nom }} {{ $litige->user->prenoms }}
                                @elseif($litige->reservation)
                                    <i class="fas fa-user"></i> {{ $litige->reservation->nom }} {{ $litige->reservation->prenoms }}
                                @else
                                    <i class="fas fa-user"></i> Client
                                @endif
                            @else
                                <i class="fas fa-user-shield"></i> {{ $litige->admin->nom ?? 'Vous' }}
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
            <div class="text-center py-4">
                <i class="fas fa-comment-slash fa-2x text-gray-300 mb-2"></i>
                <p class="text-gray-500">Aucun message pour le moment.</p>
            </div>
        @endif
    </div>
</div>

{{-- Actions --}}
@if($litige->statut != 'ferme')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="mb-3">Ajouter un message</h6>
                    <form action="{{ route('admin.litiges.addMessage', $litige) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <textarea name="message"
                                      class="form-control @error('message') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Écrivez votre réponse..."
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
                <div class="col-md-6">
                    <h6 class="mb-3">Gérer le statut</h6>
                    <form action="{{ route('admin.litiges.updateStatut', $litige) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <label>Changer le statut</label>
                            <select name="statut" class="form-control">
                                <option value="ouvert" {{ $litige->statut == 'ouvert' ? 'selected' : '' }}>Ouvert</option>
                                <option value="en_cours" {{ $litige->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="resolu" {{ $litige->statut == 'resolu' ? 'selected' : '' }}>Résolu</option>
                                <option value="ferme" {{ $litige->statut == 'ferme' ? 'selected' : '' }}>Fermé</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Mettre à jour
                        </button>
                    </form>
                    <form action="{{ route('admin.litiges.resoudre', $litige) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check-circle"></i> Marquer comme résolu
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Ce litige est fermé. Vous ne pouvez plus ajouter de messages ou modifier le statut.
    </div>
@endif

@include('admin.layouts.footer')

