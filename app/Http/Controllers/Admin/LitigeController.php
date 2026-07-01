<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Litige;
use App\Models\LitigeMessage;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LitigeController extends Controller
{
    /**
     * Affiche la liste des litiges de l'admin
     */
    public function index(Request $request)
    {
        $adminId = auth('admin')->id();

        $query = Litige::where('admin_id', $adminId)
            ->with(['reservation.objet.categorie', 'user', 'messages' => function($q) {
                $q->latest()->limit(1);
            }]);

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par priorité
        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        // Filtre par recherche (sujet, description)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('sujet', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $litiges = $query->latest('date_ouverture')->paginate(15)->withQueryString();

        // Statistiques
        $stats = [
            'total' => Litige::where('admin_id', $adminId)->count(),
            'ouverts' => Litige::where('admin_id', $adminId)->where('statut', 'ouvert')->count(),
            'en_cours' => Litige::where('admin_id', $adminId)->where('statut', 'en_cours')->count(),
            'resolus' => Litige::where('admin_id', $adminId)->where('statut', 'resolu')->count(),
            'urgents' => Litige::where('admin_id', $adminId)->where('priorite', 'urgente')->whereIn('statut', ['ouvert', 'en_cours'])->count(),
        ];

        return view('admin.litiges.index', compact('litiges', 'stats'));
    }

    /**
     * Formulaire de création d'un litige (admin / propriétaire).
     */
    public function create(Request $request)
    {
        $adminId = auth('admin')->id();
        $reservationId = $request->input('reservation_id');

        if (!$reservationId) {
            return redirect()->route('admin.reservations.index')
                ->with('error', 'Veuillez sélectionner une réservation.');
        }

        $reservation = Reservation::with(['objet.admin', 'user'])
            ->where('id', $reservationId)
            ->whereHas('objet', function ($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })
            ->firstOrFail();

        if ($reservation->statut !== 'confirmee' || !$reservation->cloturee_at) {
            return redirect()->route('admin.reservations.index')
                ->with('error', 'Le litige ne peut être ouvert que si la location est clôturée par le client.');
        }

        if ($reservation->loueur_confirme_reception) {
            return redirect()->route('admin.reservations.index')
                ->with('info', 'La réception a déjà été confirmée. Aucun litige n\'est nécessaire.');
        }

        $litigeExistant = Litige::where('reservation_id', $reservation->id)
            ->where('admin_id', $adminId)
            ->whereIn('statut', ['ouvert', 'en_cours'])
            ->exists();

        if ($litigeExistant) {
            return redirect()->route('admin.litiges.index')
                ->with('info', 'Un litige est déjà ouvert pour cette réservation.');
        }

        return view('admin.litiges.create', compact('reservation'));
    }

    /**
     * Crée un litige (admin / propriétaire).
     */
    public function store(Request $request)
    {
        $adminId = auth('admin')->id();

        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'sujet' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'priorite' => 'required|in:basse,moyenne,haute,urgente',
        ]);

        $reservation = Reservation::with(['objet.admin', 'user'])
            ->where('id', $validated['reservation_id'])
            ->whereHas('objet', function ($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })
            ->firstOrFail();

        if ($reservation->statut !== 'confirmee' || !$reservation->cloturee_at || $reservation->loueur_confirme_reception) {
            return redirect()->route('admin.reservations.index')
                ->with('error', 'Conditions non remplies pour ouvrir un litige.');
        }

        $litigeExistant = Litige::where('reservation_id', $reservation->id)
            ->where('admin_id', $adminId)
            ->whereIn('statut', ['ouvert', 'en_cours'])
            ->first();

        if ($litigeExistant) {
            return redirect()->route('admin.litiges.show', $litigeExistant)
                ->with('info', 'Un litige est déjà ouvert pour cette réservation.');
        }

        $litige = Litige::create([
            'reservation_id' => $reservation->id,
            'user_id' => $reservation->user_id,
            'admin_id' => $adminId,
            'sujet' => $validated['sujet'],
            'description' => $validated['description'],
            'priorite' => $validated['priorite'],
            'statut' => 'ouvert',
            'date_ouverture' => now(),
        ]);

        // Message initial pour garder un historique de conversation
        LitigeMessage::create([
            'litige_id' => $litige->id,
            'auteur_type' => 'admin',
            'auteur_id' => $adminId,
            'message' => $validated['description'],
            'lu' => false,
        ]);

        return redirect()->route('admin.litiges.show', $litige)
            ->with('success', 'Litige ouvert avec succès.');
    }

    /**
     * Affiche les détails d'un litige
     */
    public function show(Litige $litige)
    {
        $adminId = auth('admin')->id();

        // Vérifier que le litige appartient à l'admin
        if ($litige->admin_id !== $adminId) {
            abort(403);
        }

        $litige->load([
            'reservation.objet.categorie',
            'reservation.objet.admin',
            'user',
            'admin',
            'messages' => function($q) {
                $q->orderBy('created_at');
            }
        ]);

        // Marquer les messages non lus comme lus
        $litige->messages()
            ->where('auteur_type', 'user')
            ->where('lu', false)
            ->update(['lu' => true]);

        return view('admin.litiges.show', compact('litige'));
    }

    /**
     * Met à jour le statut d'un litige
     */
    public function updateStatut(Request $request, Litige $litige)
    {
        $adminId = auth('admin')->id();

        // Vérifier que le litige appartient à l'admin
        if ($litige->admin_id !== $adminId) {
            abort(403);
        }

        $validated = $request->validate([
            'statut' => 'required|in:ouvert,en_cours,resolu,ferme',
        ]);

        $updateData = ['statut' => $validated['statut']];

        // Si le litige est résolu ou fermé, enregistrer la date et l'auteur
        if (in_array($validated['statut'], ['resolu', 'ferme'])) {
            $updateData['date_resolution'] = now();
            $updateData['resolu_par_admin_id'] = $adminId;
        }

        $litige->update($updateData);

        return back()->with('success', 'Le statut du litige a été mis à jour avec succès.');
    }

    /**
     * Ajoute un message à un litige
     */
    public function addMessage(Request $request, Litige $litige)
    {
        $adminId = auth('admin')->id();

        // Vérifier que le litige appartient à l'admin
        if ($litige->admin_id !== $adminId) {
            abort(403);
        }

        // Vérifier que le litige n'est pas fermé
        if ($litige->statut === 'ferme') {
            return back()->withErrors(['message' => 'Ce litige est fermé. Vous ne pouvez plus ajouter de messages.']);
        }

        $validated = $request->validate([
            'message' => 'required|string|min:5',
        ]);

        // Créer le message
        LitigeMessage::create([
            'litige_id' => $litige->id,
            'auteur_type' => 'admin',
            'auteur_id' => $adminId,
            'message' => $validated['message'],
            'lu' => false,
        ]);

        // Mettre à jour le statut du litige si nécessaire
        if ($litige->statut === 'ouvert') {
            $litige->update(['statut' => 'en_cours']);
        }

        return back()->with('success', 'Votre message a été ajouté avec succès.');
    }

    /**
     * Marque un litige comme résolu
     */
    public function resoudre(Request $request, Litige $litige)
    {
        $adminId = auth('admin')->id();

        // Vérifier que le litige appartient à l'admin
        if ($litige->admin_id !== $adminId) {
            abort(403);
        }

        $litige->update([
            'statut' => 'resolu',
            'date_resolution' => now(),
            'resolu_par_admin_id' => $adminId,
        ]);

        return back()->with('success', 'Le litige a été marqué comme résolu.');
    }
}
