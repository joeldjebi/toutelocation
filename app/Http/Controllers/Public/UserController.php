<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Affiche le tableau de bord de l'utilisateur
     */
    public function dashboard()
    {
        $user = Auth::user();
        $reservations = Reservation::where('user_id', $user->id)
            ->with('objet.categorie', 'objet.admin')
            ->latest('created_at')
            ->get();

        // Grouper les réservations par groupe_reservation_id
        $groupedReservations = $reservations->groupBy(function($reservation) {
            return $reservation->groupe_reservation_id ?? 'single_' . $reservation->id;
        })->take(5);

        return view('public.user.dashboard', [
            'groupedReservations' => $groupedReservations,
            'reservations' => $reservations
        ]);
    }

    /**
     * Affiche toutes les réservations de l'utilisateur
     */
    public function reservations(Request $request)
    {
        $user = Auth::user();
        
        $query = Reservation::where('user_id', $user->id)
            ->with('objet.categorie', 'objet.admin');

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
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

        return view('public.user.reservations', [
            'groupedReservations' => $items,
            'reservations' => $paginator
        ]);
    }

    /**
     * Affiche le formulaire de profil
     */
    public function profile()
    {
        $user = Auth::user();
        return view('public.user.profile', compact('user'));
    }

    /**
     * Met à jour le profil de l'utilisateur
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'telephone' => 'required|string|max:20',
        ]);

        $user->update([
            'name' => $validated['nom'] . ' ' . $validated['prenoms'],
            'nom' => $validated['nom'],
            'prenoms' => $validated['prenoms'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
        ]);

        return redirect()->route('public.user.profile')
            ->with('success', 'Votre profil a été mis à jour avec succès.');
    }

    /**
     * Affiche le formulaire de changement de mot de passe
     */
    public function showChangePasswordForm()
    {
        return view('public.user.change-password');
    }

    /**
     * Met à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Vérifier le mot de passe actuel
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.'])->withInput();
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('public.user.profile')
            ->with('success', 'Votre mot de passe a été modifié avec succès.');
    }
}
