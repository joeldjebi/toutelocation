<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    /**
     * Affiche le formulaire de création d'un avis
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $reservationId = $request->input('reservation_id');

        if (!$reservationId) {
            return redirect()->route('public.user.reservations')
                ->with('error', 'Veuillez sélectionner une réservation.');
        }

        // Vérifier que la réservation appartient à l'utilisateur et est confirmée
        $reservation = Reservation::where('id', $reservationId)
            ->where('user_id', $user->id)
            ->where('statut', 'confirmee')
            ->with('objet.categorie')
            ->firstOrFail();

        // Vérifier qu'il n'y a pas déjà un avis pour cette réservation
        $avisExistant = Avis::where('reservation_id', $reservationId)
            ->where('user_id', $user->id)
            ->exists();

        if ($avisExistant) {
            return redirect()->route('public.user.reservations')
                ->with('error', 'Vous avez déjà donné votre avis pour cette réservation.');
        }

        return view('public.avis.create', compact('reservation'));
    }

    /**
     * Crée un nouvel avis
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        // Vérifier que la réservation appartient à l'utilisateur et est confirmée
        $reservation = Reservation::where('id', $validated['reservation_id'])
            ->where('user_id', $user->id)
            ->where('statut', 'confirmee')
            ->with('objet')
            ->firstOrFail();

        // Vérifier qu'il n'y a pas déjà un avis
        $avisExistant = Avis::where('reservation_id', $validated['reservation_id'])
            ->where('user_id', $user->id)
            ->exists();

        if ($avisExistant) {
            return back()->withErrors(['reservation_id' => 'Vous avez déjà donné votre avis pour cette réservation.'])->withInput();
        }

        // Créer l'avis (non approuvé par défaut, nécessite modération)
        $avis = Avis::create([
            'reservation_id' => $validated['reservation_id'],
            'user_id' => $user->id,
            'objet_id' => $reservation->objet_id,
            'note' => $validated['note'],
            'commentaire' => $validated['commentaire'] ?? null,
            'approuve' => true, // Auto-approuvé pour l'instant, peut être changé pour nécessiter modération
        ]);

        return redirect()->route('public.objets.show', $reservation->objet)
            ->with('success', 'Votre avis a été enregistré avec succès. Merci pour votre retour !');
    }
}
