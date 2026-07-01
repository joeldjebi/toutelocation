@extends('public.layouts.app')

@section('title', 'Demandes de location')

@include('public.proprietaire.styles')
@push('styles')
<style>
    .resa-page-title { font-size: 1.25rem; font-weight: 700; color: #111827; margin-bottom: 0; }
    .proprio-section { background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); border: 1px solid #f0f0f0; overflow: hidden; }
    .proprio-section-header { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; background: #fafafa; }
    .proprio-section-header h2 { font-size: 0.95rem; font-weight: 600; color: #111827; margin: 0; }
    .resa-filters .form-control, .resa-filters .form-select { font-size: 0.85rem; border-radius: 8px; border-color: #e5e7eb; }
    .resa-filters .form-control:focus, .resa-filters .form-select:focus { border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15); }
    .resa-groupe { margin-bottom: 1rem; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; transition: border-color 0.2s, box-shadow 0.2s; }
    .resa-groupe:hover { border-color: #059669; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.08); }
    .resa-groupe.multiple { border-left: 4px solid #059669; }
    .resa-groupe-header { padding: 0.6rem 1rem; background: #f3f4f6; font-size: 0.875rem; font-weight: 600; color: #374151; }
    .resa-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
    .resa-table th { padding: 0.65rem 1rem; text-align: left; font-weight: 600; color: #374151; background: #f9fafb; border-bottom: 1px solid #e5e7eb; }
    .resa-table td { padding: 0.65rem 1rem; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
    .resa-table tbody tr:last-child td { border-bottom: none; }
    .resa-table tbody tr:hover { background: #f9fafb; }
    .resa-table .client-name { font-weight: 600; color: #111827; }
    .resa-table .client-meta { font-size: 0.8rem; color: #6b7280; }
    .resa-badge { display: inline-block; padding: 0.25rem 0.6rem; border-radius: 8px; font-size: 0.75rem; font-weight: 500; }
    .resa-badge.en_attente { background: #fef3c7; color: #92400e; }
    .resa-badge.confirmee { background: #d1fae5; color: #065f46; }
    .resa-badge.annulee { background: #fee2e2; color: #991b1b; }
    .resa-actions .btn { padding: 0.35rem 0.6rem; font-size: 0.8rem; border-radius: 8px; }
    .resa-empty { text-align: center; padding: 2.5rem 1.5rem; color: #6b7280; }
    .resa-empty-icon { font-size: 2.5rem; color: #d1d5db; margin-bottom: 0.75rem; }
    .resa-pagination { padding: 1rem; border-top: 1px solid #f3f4f6; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <h1 class="resa-page-title mb-3"><i class="fas fa-calendar-check text-success me-2"></i>Demandes de location</h1>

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

            @php $adminId = auth()->user()->admin->id; @endphp

            <div class="proprio-section mb-3">
                <div class="proprio-section-header">
                    <h2><i class="fas fa-filter me-2 text-muted"></i>Filtres</h2>
                </div>
                <div class="p-3 resa-filters">
                    <form method="GET" action="{{ route('public.user.proprietaire.reservations.index') }}" class="row g-2">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Nom, prénoms, email..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <select name="statut" class="form-select form-select-sm">
                                <option value="">Statut</option>
                                <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="confirmee" {{ request('statut') == 'confirmee' ? 'selected' : '' }}>Confirmée</option>
                                <option value="annulee" {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="objet_id" class="form-select form-select-sm">
                                <option value="">Tous les objets</option>
                                @foreach($objets as $objet)
                                    <option value="{{ $objet->id }}" {{ request('objet_id') == $objet->id ? 'selected' : '' }}>{{ $objet->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success btn-sm w-100"><i class="fas fa-search me-1"></i>Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="proprio-section">
                <div class="proprio-section-header">
                    <h2 class="mb-0">Liste des demandes</h2>
                </div>
                @if(count($groupedReservations) > 0)
                    <div class="p-3">
                        @foreach($groupedReservations as $groupeId => $groupeReservations)
                            @php
                                $isMultiple = $groupeReservations->count() > 1;
                            @endphp
                            <div class="resa-groupe {{ $isMultiple ? 'multiple' : '' }}">
                                @if($isMultiple)
                                    <div class="resa-groupe-header"><i class="fas fa-layer-group me-2"></i>Commande groupée ({{ $groupeReservations->count() }} objet(s))</div>
                                @endif
                                <div class="table-responsive">
                                    <table class="resa-table">
                                        <thead>
                                            <tr>
                                                <th>Client</th>
                                                <th>Objet</th>
                                                <th>Période</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($groupeReservations as $reservation)
                                                <tr>
                                                    <td>
                                                        <span class="client-name">{{ $reservation->nom }} {{ $reservation->prenoms }}</span>
                                                        <br><span class="client-meta">{{ $reservation->email }} · {{ $reservation->telephone }}</span>
                                                    </td>
                                                    <td>{{ $reservation->objet->nom }}</td>
                                                    <td>{{ $reservation->date_debut->format('d/m/Y') }} – {{ $reservation->date_fin->format('d/m/Y') }} <span class="text-muted">({{ $reservation->date_debut->diffInDays($reservation->date_fin) + 1 }} j.)</span></td>
                                                    <td>
                                                        <span class="resa-badge {{ $reservation->statut }}">
                                                            @if($reservation->statut == 'en_attente')
                                                                En attente
                                                            @elseif($reservation->statut == 'confirmee')
                                                                Confirmée
                                                            @else
                                                                Annulée
                                                            @endif
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="resa-actions d-flex gap-1">
                                                            <a href="{{ route('public.user.proprietaire.reservations.show', $reservation) }}" class="btn btn-outline-primary btn-sm" title="Voir le détail">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            @if($reservation->statut == 'en_attente' && (int) $reservation->objet->admin_id === (int) $adminId)
                                                                <form action="{{ route('public.user.proprietaire.reservations.updateStatut', $reservation) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <input type="hidden" name="statut" value="confirmee">
                                                                    <button type="submit" class="btn btn-success btn-sm" title="Confirmer"><i class="fas fa-check"></i></button>
                                                                </form>
                                                                <form action="{{ route('public.user.proprietaire.reservations.updateStatut', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('Annuler cette réservation ?');">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <input type="hidden" name="statut" value="annulee">
                                                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Annuler"><i class="fas fa-times"></i></button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="resa-pagination d-flex justify-content-center">
                        {{ $reservations->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="resa-empty">
                        <div class="resa-empty-icon"><i class="fas fa-calendar-times"></i></div>
                        <p class="mb-0">Aucune réservation pour le moment.</p>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>

@endsection
