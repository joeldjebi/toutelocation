<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Affiche la liste des réservations des objets de l'admin
     */
    public function index(Request $request)
    {
        $adminId = auth('admin')->id();

        // Récupérer les réservations des objets de l'admin
        $query = Reservation::with(['objet.categorie', 'objet.admin', 'user'])
            ->whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            });

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par objet
        if ($request->filled('objet_id')) {
            $query->where('objet_id', $request->objet_id);
        }

        // Filtre par recherche (nom, prénoms, email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', '%' . $search . '%')
                  ->orWhere('prenoms', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $reservations = $query->latest('created_at')->get();

        // Grouper les réservations par groupe_reservation_id
        $groupedReservations = $reservations->groupBy(function($reservation) {
            return $reservation->groupe_reservation_id ?? 'single_' . $reservation->id;
        });

        // Paginer les groupes (15 groupes par page)
        $currentPage = $request->get('page', 1);
        $perPage = 15;
        $items = $groupedReservations->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $total = $groupedReservations->count();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Récupérer les objets de l'admin pour le filtre
        $objets = \App\Models\Objet::where('admin_id', $adminId)
            ->orderBy('nom')
            ->get();

        return view('admin.reservations.index', [
            'groupedReservations' => $items,
            'reservations' => $paginator,
            'objets' => $objets
        ]);
    }

    /**
     * Affiche les détails d'une réservation
     */
    public function show(Reservation $reservation)
    {
        $adminId = auth('admin')->id();

        // Vérifier que la réservation appartient à un objet de l'admin
        if ($reservation->objet->admin_id !== $adminId) {
            abort(403);
        }

        $reservation->load(['objet.categorie', 'objet.admin', 'user']);

        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Met à jour le statut d'une réservation
     */
    public function updateStatut(Request $request, Reservation $reservation)
    {
        // Charger la relation objet
        $reservation->load('objet');
        
        // Vérifier que la réservation appartient à un objet de l'admin
        if ($reservation->objet->admin_id !== auth('admin')->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'statut' => 'required|in:en_attente,confirmee,annulee',
        ]);

        $reservation->update($validated);

        return back()->with('success', 'Statut de la réservation mis à jour avec succès.');
    }
}
