<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Avis;
use App\Models\Litige;
use App\Models\ModeleEconomique;
use App\Models\Reservation;
use App\Models\Ville;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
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
            ->limit(50)
            ->get();

        $groupedReservations = $reservations->groupBy(function ($reservation) {
            return $reservation->groupe_reservation_id ?? 'single_' . $reservation->id;
        })->take(5);

        $reservationIds = $groupedReservations->flatten(1)->pluck('id')->unique();
        $reservationIdsAvecLitige = Litige::whereIn('reservation_id', $reservationIds)
            ->where('user_id', $user->id)
            ->whereIn('statut', ['ouvert', 'en_cours'])
            ->pluck('reservation_id');
        $reservationIdsAvecAvis = Avis::whereIn('reservation_id', $reservationIds)
            ->where('user_id', $user->id)
            ->pluck('reservation_id');

        $hasEspaceProprietaire = $user->admin()->exists();
        $profilComplet = !empty($user->nom) && !empty($user->prenoms) && !empty($user->telephone);

        return view('public.user.dashboard', [
            'groupedReservations' => $groupedReservations,
            'reservations' => $reservations,
            'reservationIdsAvecLitige' => $reservationIdsAvecLitige,
            'reservationIdsAvecAvis' => $reservationIdsAvecAvis,
            'hasEspaceProprietaire' => $hasEspaceProprietaire,
            'profilComplet' => $profilComplet,
        ]);
    }

    /**
     * Affiche toutes les réservations de l'utilisateur
     */
    public function reservations(Request $request)
    {
        $user = Auth::user();
        
        $query = Reservation::where('user_id', $user->id)
            ->with('objet.categorie', 'objet.admin', 'reversementOperations');

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par recherche (objet / catégorie / propriétaire)
        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('objet', function ($q2) use ($search) {
                        $q2->where('nom', 'like', "%{$search}%")
                            ->orWhere('type', 'like', "%{$search}%")
                            ->orWhereHas('categorie', function ($q3) use ($search) {
                                $q3->where('nom', 'like', "%{$search}%");
                            })
                            ->orWhereHas('admin', function ($q4) use ($search) {
                                $q4->where('nom_structure', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                    });
                });
            }
        }

        // Filtre par type (objet/service)
        if ($request->filled('type') && in_array($request->type, ['objet', 'service'], true)) {
            $query->whereHas('objet', function ($q) use ($request) {
                $q->where('type', $request->type);
            });
        }

        // Filtre par date (date_debut)
        if ($request->filled('date_from')) {
            $query->whereDate('date_debut', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date_debut', '<=', $request->date_to);
        }

        $reservations = $query->latest('created_at')->get();

        // Grouper les réservations par groupe_reservation_id
        $groupedReservations = $reservations->groupBy(function($reservation) {
            return $reservation->groupe_reservation_id ?? 'single_' . $reservation->id;
        });

        // Paginer les groupes (10 groupes par page)
        $currentPage = $request->get('page', 1);
        $perPage = 10;
        $items = $groupedReservations->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $total = $groupedReservations->count();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $reservationIds = $items->flatten(1)->pluck('id')->unique();
        $reservationIdsAvecLitige = Litige::whereIn('reservation_id', $reservationIds)
            ->where('user_id', $user->id)
            ->whereIn('statut', ['ouvert', 'en_cours'])
            ->pluck('reservation_id');
        $reservationIdsAvecAvis = Avis::whereIn('reservation_id', $reservationIds)
            ->where('user_id', $user->id)
            ->pluck('reservation_id');

        return view('public.user.reservations', [
            'groupedReservations' => $items,
            'reservations' => $paginator,
            'reservationIdsAvecLitige' => $reservationIdsAvecLitige,
            'reservationIdsAvecAvis' => $reservationIdsAvecAvis,
        ]);
    }

    /**
     * Affiche le formulaire de profil
     */
    public function profile()
    {
        $user = Auth::user();
        $user->load('admin');
        $villes = Ville::orderBy('nom')->get();
        $proprietairePeutChangerModeleEco = (bool) \App\Models\Setting::get('proprietaire_peut_changer_modele_economique', false);

        $hasDemandeActiveModeleEco = false;
        if ($user->admin) {
            $adminId = $user->admin->id;
            $hasDemandeActiveModeleEco = Reservation::whereHas('objet', function ($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->whereIn('statut', ['en_attente', 'en_cours'])->exists();
        }

        $modelesEconomiques = ModeleEconomique::where('actif', true)->orderBy('id')->get();

        return view('public.user.profile', compact('user', 'villes', 'proprietairePeutChangerModeleEco', 'hasDemandeActiveModeleEco', 'modelesEconomiques'));
    }

    /**
     * Met à jour le profil de l'utilisateur
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'telephone' => 'required|string|max:20',
            'ville_id' => 'nullable|exists:villes,id',
            'commune_id' => 'nullable|exists:communes,id',
        ];
        $proprietairePeutChangerModeleEco = (bool) \App\Models\Setting::get('proprietaire_peut_changer_modele_economique', false);
        $hasDemandeActiveModeleEco = false;
        if ($user->admin) {
            $adminId = $user->admin->id;
            $hasDemandeActiveModeleEco = Reservation::whereHas('objet', function ($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->whereIn('statut', ['en_attente', 'en_cours'])->exists();
        }

        if ($proprietairePeutChangerModeleEco && $user->admin && !$hasDemandeActiveModeleEco) {
            $allowedCodes = ModeleEconomique::where('actif', true)->pluck('code')->all();
            // Fallback si la table n'est pas encore seedée
            $allowedCodes = !empty($allowedCodes) ? $allowedCodes : ['commission_prepayee', 'paiement_client'];
            $rules['modele_economique'] = ['required', Rule::in($allowedCodes)];
        }
        $validated = $request->validate($rules, [], [
            'ville_id' => 'ville',
            'commune_id' => 'commune',
        ]);

        if (!empty($validated['commune_id']) && !empty($validated['ville_id'])) {
            $commune = \App\Models\Commune::where('id', $validated['commune_id'])->where('ville_id', $validated['ville_id'])->exists();
            if (!$commune) {
                throw ValidationException::withMessages([
                    'commune_id' => ['La commune sélectionnée n\'appartient pas à la ville choisie.'],
                ]);
            }
        }

        $user->update([
            'name' => $validated['nom'] . ' ' . $validated['prenoms'],
            'nom' => $validated['nom'],
            'prenoms' => $validated['prenoms'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'ville_id' => $validated['ville_id'] ?? null,
            'commune_id' => $validated['commune_id'] ?? null,
        ]);

        if ($proprietairePeutChangerModeleEco && $user->admin && !$hasDemandeActiveModeleEco && isset($validated['modele_economique'])) {
            $user->admin->update(['modele_economique' => $validated['modele_economique']]);
        }

        return redirect()->route('public.user.profile')
            ->with('success', 'Votre profil a été mis à jour avec succès.');
    }

    /**
     * Détail d'une réservation avec historique des versements (caution / location).
     */
    public function showReservation(Reservation $reservation)
    {
        if ($reservation->user_id !== (int) Auth::id()) {
            abort(403);
        }
        $reservation->load('objet.categorie', 'objet.admin', 'reversementOperations');
        return view('public.user.reservations.show', compact('reservation'));
    }

    /**
     * Formulaire : confirmer la réception du produit (photo + commentaire)
     */
    public function receptionForm(Reservation $reservation)
    {
        if ($reservation->user_id !== (int) Auth::id()) {
            abort(403);
        }
        if ($reservation->statut !== 'confirmee') {
            return redirect()->route('public.user.reservations')
                ->with('error', 'Cette réservation n\'est pas confirmée.');
        }
        if ($reservation->photo_reception) {
            return redirect()->route('public.user.reservations')
                ->with('info', 'Vous avez déjà confirmé la réception pour cette réservation.');
        }
        $reservation->load('objet.categorie');
        return view('public.user.reception', compact('reservation'));
    }

    /**
     * Enregistre la réception du produit (photo obligatoire + commentaire)
     */
    public function storeReception(Request $request, Reservation $reservation)
    {
        if ($reservation->user_id !== (int) Auth::id()) {
            abort(403);
        }
        if ($reservation->statut !== 'confirmee' || $reservation->photo_reception) {
            return redirect()->route('public.user.reservations')
                ->with('error', 'Action non autorisée.');
        }

        $validated = $request->validate([
            'photo_reception' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'commentaire_reception' => 'nullable|string|max:2000',
        ], [
            'photo_reception.required' => 'La photo du produit reçu est obligatoire.',
            'photo_reception.image' => 'Le fichier doit être une image.',
        ]);

        $dir = public_path('images/reservations');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $image = $request->file('photo_reception');
        $imageName = time() . '_' . uniqid() . '_reception.' . $image->getClientOriginalExtension();
        $image->move($dir, $imageName);
        $path = 'images/reservations/' . $imageName;

        $reservation->update([
            'photo_reception' => $path,
            'commentaire_reception' => $validated['commentaire_reception'] ?? null,
        ]);

        return redirect()->route('public.user.reservations')
            ->with('success', 'Réception enregistrée. Vous pourrez clôturer la location et noter l\'objet en fin de location.');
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

    /**
     * Affiche le formulaire "Devenir propriétaire" (compléter infos pour créer un espace loueur)
     */
    public function devenirProprietaireForm()
    {
        $user = Auth::user();

        if ($user->admin) {
            return redirect()->route('public.user.dashboard')
                ->with('info', 'Vous avez déjà un espace propriétaire. Utilisez le lien ci-dessous pour y accéder.');
        }

        if (empty($user->nom) || empty($user->prenoms) || empty($user->telephone)) {
            return redirect()->route('public.user.profile')
                ->with('warning', 'Veuillez compléter votre profil (nom, prénoms, téléphone) avant de devenir propriétaire.');
        }

        return view('public.user.devenir-proprietaire', compact('user'));
    }

    /**
     * Crée ou lie le compte propriétaire (admin) à l'utilisateur
     */
    public function storeDevenirProprietaire(Request $request)
    {
        $user = Auth::user();

        if ($user->admin) {
            return redirect()->route('public.user.dashboard')
                ->with('info', 'Vous avez déjà un espace propriétaire.');
        }

        if (empty($user->nom) || empty($user->prenoms) || empty($user->telephone)) {
            return redirect()->route('public.user.profile')
                ->with('warning', 'Veuillez compléter votre profil avant de devenir propriétaire.');
        }

        $validated = $request->validate([
            'nom_structure' => 'required|string|max:255',
            'adresse' => 'required|string|max:500',
        ]);

        $existingAdmin = Admin::where('email', $user->email)->first();

        if ($existingAdmin) {
            $existingAdmin->update([
                'user_id' => $user->id,
                'nom' => $user->nom,
                'prenoms' => $user->prenoms,
                'mobile' => $user->telephone ?? $existingAdmin->mobile,
            ]);
            return redirect()->route('public.user.dashboard')
                ->with('success', 'Votre espace propriétaire est maintenant lié à ce compte.');
        }

        Admin::create([
            'user_id' => $user->id,
            'nom' => $user->nom,
            'prenoms' => $user->prenoms,
            'email' => $user->email,
            'mobile' => $user->telephone,
            'nom_structure' => $validated['nom_structure'],
            'adresse' => $validated['adresse'],
            'password' => $user->password,
            'actif' => true,
        ]);

        return redirect()->route('public.user.dashboard')
            ->with('success', 'Votre espace propriétaire a été créé. Cliquez sur « Accéder à mon espace propriétaire » pour gérer vos objets et demandes de location.');
    }
}
