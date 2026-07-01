<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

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

        // Pour un objet loué, la réception doit avoir été confirmée (photo obligatoire)
        if (!$reservation->photo_reception) {
            return redirect()->route('public.user.reservations')
                ->with('warning', 'Veuillez d\'abord confirmer la réception du produit (photo + commentaire) avant de clôturer la location et noter.');
        }

        // Modèle 2 : on autorise la clôture côté client même si `paye` n'est pas encore passé à true.
        // Le reversement au loueur est géré côté back (vérification Jeko / sync) et n'a pas besoin de bloquer la saisie de l'avis.
        $reservation->load('objet.admin');

        // Photo de fin obligatoire uniquement si le propriétaire n'est pas en modèle prépayé
        $photoFinRequired = $reservation->objet->admin->modele_economique !== 'commission_prepayee';

        return view('public.avis.create', compact('reservation', 'photoFinRequired'));
    }

    /**
     * Crée un nouvel avis
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Vérifier la réservation d'abord pour connaître le modèle économique
        $reservation = Reservation::where('id', $request->input('reservation_id'))
            ->where('user_id', $user->id)
            ->where('statut', 'confirmee')
            ->with('objet.admin')
            ->firstOrFail();

        $photoFinRequired = $reservation->objet->admin->modele_economique !== 'commission_prepayee';

        $rules = [
            'reservation_id' => 'required|exists:reservations,id',
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
            'photo_fin' => $photoFinRequired
                ? 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
                : 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ];
        $validated = $request->validate($rules, [], [
            'photo_fin.required' => 'La photo de fin de location est obligatoire.',
            'photo_fin.image' => 'Le fichier doit être une image.',
        ]);

        if (!$reservation->photo_reception) {
            return back()->withErrors(['reservation_id' => 'Veuillez d\'abord confirmer la réception du produit.'])->withInput();
        }

        // Vérifier qu'il n'y a pas déjà un avis
        $avisExistant = Avis::where('reservation_id', $validated['reservation_id'])
            ->where('user_id', $user->id)
            ->exists();

        if ($avisExistant) {
            return back()->withErrors(['reservation_id' => 'Vous avez déjà donné votre avis pour cette réservation.'])->withInput();
        }

        $imagePath = null;
        if ($request->hasFile('photo_fin')) {
            $dir = public_path('images/reservations');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $image = $request->file('photo_fin');
            $imageName = time() . '_' . uniqid() . '_fin.' . $image->getClientOriginalExtension();
            $image->move($dir, $imageName);
            $imagePath = 'images/reservations/' . $imageName;
        }

        $reservation->update([
            'photo_fin' => $imagePath,
            'commentaire_fin' => $validated['commentaire'] ?? null,
            'cloturee_at' => now(),
        ]);

        $avis = Avis::create([
            'reservation_id' => $validated['reservation_id'],
            'user_id' => $user->id,
            'objet_id' => $reservation->objet_id,
            'note' => $validated['note'],
            'commentaire' => $validated['commentaire'] ?? null,
            'image' => $imagePath,
            'approuve' => true,
        ]);

        // Modèle 2 : créditer balance_paiement_client du loueur (montant - commission)
        $admin = $reservation->objet->admin;
        if ($admin->modele_economique === 'paiement_client' && $reservation->paye && !$reservation->reversement_loueur_at) {
            $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
            $montantLocation = (float) $reservation->objet->prix_location * $jours;
            $commission = \App\Helpers\SettingHelper::calculerCommissionModel2($montantLocation);
            $montantLoueur = $montantLocation - $commission;
            $admin->increment('balance_paiement_client', $montantLoueur);
            $reservation->update(['reversement_loueur_at' => now()]);
        }

        return redirect()->route('public.objets.show', $reservation->objet)
            ->with('success', 'Merci ! Votre avis et la photo de fin de location ont été enregistrés.');
    }
}
