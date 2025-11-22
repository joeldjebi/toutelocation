<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Objet;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ObjetController extends Controller
{
    /**
     * Affiche la liste publique des objets disponibles
     */
    public function index(Request $request)
    {
        $query = Objet::with(['categorie', 'conditions'])
            ->where('disponible', true);

        // Filtre par recherche
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }

        // Filtre par catégorie
        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        // Filtre par prix max
        if ($request->filled('prix_max')) {
            $query->where('prix_location', '<=', $request->prix_max);
        }

        $objets = $query->with('avisApprouves')->latest()->paginate(12)->withQueryString();

        // Charger les notes moyennes pour chaque objet
        foreach ($objets->items() as $objet) {
            $objet->note_moyenne = $objet->avisApprouves->avg('note') ?? 0;
            $objet->nombre_avis = $objet->avisApprouves->count();
        }

        // Récupérer toutes les catégories uniques pour le filtre
        $categories = \App\Models\Categorie::whereHas('objets', function($query) {
                $query->where('disponible', true);
            })
            ->withCount(['objets' => function($query) {
                $query->where('disponible', true);
            }])
            ->orderBy('nom')
            ->get()
            ->unique('nom')
            ->values();

        return view('public.objets.index', compact('objets', 'categories'));
    }

    /**
     * Affiche les détails d'un objet
     */
    public function show(Objet $objet)
    {
        if (!$objet->disponible) {
            abort(404);
        }

        $objet->load(['categorie', 'conditions', 'admin']);

        // Récupérer les avis approuvés de l'objet
        $avis = \App\Models\Avis::where('objet_id', $objet->id)
            ->where('approuve', true)
            ->with('user')
            ->latest('created_at')
            ->paginate(5);

        // Calculer la note moyenne
        $noteMoyenne = $objet->avisApprouves()->avg('note') ?? 0;
        $nombreAvis = $objet->avisApprouves()->count();

        // Récupérer d'autres objets de la même catégorie
        $objetsSimilaires = Objet::where('categorie_id', $objet->categorie_id)
            ->where('id', '!=', $objet->id)
            ->where('disponible', true)
            ->limit(4)
            ->get();

        return view('public.objets.show', compact('objet', 'objetsSimilaires', 'avis', 'noteMoyenne', 'nombreAvis'));
    }

    /**
     * Affiche le formulaire de réservation
     */
    public function reservation(Objet $objet)
    {
        if (!$objet->disponible) {
            abort(404);
        }

        $objet->load(['categorie', 'conditions']);
        return view('public.objets.reservation', compact('objet'));
    }

    /**
     * Traite la demande de réservation
     */
    public function storeReservation(Request $request, Objet $objet)
    {
        if (!$objet->disponible) {
            return back()->withErrors(['error' => 'Cet objet n\'est plus disponible.'])->withInput();
        }

        $user = Auth::user();
        $creerCompte = $request->has('creer_compte') && $request->creer_compte == '1';

        // Règles de validation
        $rules = [
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:20',
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin' => 'required|date|after:date_debut',
            'message' => 'nullable|string',
        ];

        // Si l'utilisateur veut créer un compte, ajouter la validation du mot de passe
        if (!$user && $creerCompte) {
            $rules['password'] = 'required|string|min:8';
        }

        $validated = $request->validate($rules);

        // Si l'utilisateur est connecté, utiliser son email et lier la réservation
        if ($user) {
            // Utiliser l'email de l'utilisateur connecté (ne peut pas être modifié)
            $validated['email'] = $user->email;
        }

        // Vérifier que les dates ne chevauchent pas avec d'autres réservations
        $reservationsExistantes = Reservation::where('objet_id', $objet->id)
            ->where('statut', '!=', 'annulee')
            ->where(function($query) use ($validated) {
                $query->whereBetween('date_debut', [$validated['date_debut'], $validated['date_fin']])
                      ->orWhereBetween('date_fin', [$validated['date_debut'], $validated['date_fin']])
                      ->orWhere(function($q) use ($validated) {
                          $q->where('date_debut', '<=', $validated['date_debut'])
                            ->where('date_fin', '>=', $validated['date_fin']);
                      });
            })
            ->exists();

        if ($reservationsExistantes) {
            return back()->withErrors(['date_debut' => 'Ces dates ne sont pas disponibles. Veuillez choisir d\'autres dates.'])->withInput();
        }

        // Créer le compte utilisateur si demandé
        if (!$user && $creerCompte) {
            // Vérifier si l'email existe déjà
            $existingUser = User::where('email', $validated['email'])->first();

            if ($existingUser) {
                return back()->withErrors(['email' => 'Cet email est déjà utilisé. Veuillez vous connecter ou utiliser un autre email.'])->withInput();
            }

            // Créer le nouvel utilisateur
            $user = User::create([
                'name' => $validated['nom'] . ' ' . $validated['prenoms'],
                'nom' => $validated['nom'],
                'prenoms' => $validated['prenoms'],
                'email' => $validated['email'],
                'telephone' => $validated['telephone'],
                'password' => Hash::make($validated['password']),
            ]);

            // Connecter automatiquement l'utilisateur
            Auth::login($user);
        }

        // Créer la réservation
        $reservationData = [
            'objet_id' => $objet->id,
            'nom' => $validated['nom'],
            'prenoms' => $validated['prenoms'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'message' => $validated['message'] ?? null,
            'statut' => 'en_attente',
        ];

        // Lier la réservation à l'utilisateur si connecté
        if ($user) {
            $reservationData['user_id'] = $user->id;
        }

        Reservation::create($reservationData);

        $message = 'Votre demande de réservation a été envoyée avec succès. Vous recevrez une confirmation par email.';
        if (!$user && $creerCompte) {
            $message = 'Votre compte a été créé et votre demande de réservation a été envoyée avec succès. Vous êtes maintenant connecté.';
        }

        return redirect()->route('public.objets.show', $objet)
            ->with('success', $message);
    }

    /**
     * Affiche le formulaire de réservation pour plusieurs objets
     */
    public function reservationMultiple(Request $request)
    {
        $objetIds = $request->input('objets', []);

        // Dédupliquer les IDs
        $objetIds = array_unique(array_filter($objetIds));

        if (empty($objetIds)) {
            return redirect()->route('public.objets.index')
                ->with('error', 'Veuillez sélectionner au moins un objet à réserver.');
        }

        $objets = Objet::with(['categorie', 'conditions', 'admin'])
            ->whereIn('id', $objetIds)
            ->where('disponible', true)
            ->get();

        if ($objets->isEmpty()) {
            return redirect()->route('public.objets.index')
                ->with('error', 'Aucun objet valide sélectionné.');
        }

        return view('public.objets.reservation-multiple', compact('objets'));
    }

    /**
     * Traite la demande de réservation pour plusieurs objets
     */
    public function storeReservationMultiple(Request $request)
    {
        $objetIds = $request->input('objets', []);

        // Dédupliquer les IDs
        $objetIds = array_unique(array_filter($objetIds));

        if (empty($objetIds)) {
            return back()->withErrors(['error' => 'Veuillez sélectionner au moins un objet à réserver.'])->withInput();
        }

        $objets = Objet::whereIn('id', $objetIds)
            ->where('disponible', true)
            ->get();

        if ($objets->isEmpty()) {
            return back()->withErrors(['error' => 'Aucun objet valide sélectionné.'])->withInput();
        }

        $user = Auth::user();
        $creerCompte = $request->has('creer_compte') && $request->creer_compte == '1';

        // Règles de validation
        $rules = [
            'objets' => 'required|array|min:1',
            'objets.*' => 'exists:objets,id',
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:20',
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin' => 'required|date|after:date_debut',
            'message' => 'nullable|string',
        ];

        // Si l'utilisateur veut créer un compte, ajouter la validation du mot de passe
        if (!$user && $creerCompte) {
            $rules['password'] = 'required|string|min:8';
        }

        $validated = $request->validate($rules);

        // Si l'utilisateur est connecté, utiliser son email et lier la réservation
        if ($user) {
            $validated['email'] = $user->email;
        }

        // Générer un ID de groupe unique pour toutes les réservations
        $groupeReservationId = Str::uuid()->toString();

        // Créer le compte utilisateur si demandé
        if (!$user && $creerCompte) {
            // Vérifier si l'email existe déjà
            $existingUser = User::where('email', $validated['email'])->first();

            if ($existingUser) {
                return back()->withErrors(['email' => 'Cet email est déjà utilisé. Veuillez vous connecter ou utiliser un autre email.'])->withInput();
            }

            // Créer le nouvel utilisateur
            $user = User::create([
                'name' => $validated['nom'] . ' ' . $validated['prenoms'],
                'nom' => $validated['nom'],
                'prenoms' => $validated['prenoms'],
                'email' => $validated['email'],
                'telephone' => $validated['telephone'],
                'password' => Hash::make($validated['password']),
            ]);

            // Connecter automatiquement l'utilisateur
            Auth::login($user);
        }

        $reservationsCreees = 0;
        $erreurs = [];

        // Créer une réservation pour chaque objet
        foreach ($objets as $objet) {
            // Vérifier que les dates ne chevauchent pas avec d'autres réservations
            $reservationsExistantes = Reservation::where('objet_id', $objet->id)
                ->where('statut', '!=', 'annulee')
                ->where(function($query) use ($validated) {
                    $query->whereBetween('date_debut', [$validated['date_debut'], $validated['date_fin']])
                          ->orWhereBetween('date_fin', [$validated['date_debut'], $validated['date_fin']])
                          ->orWhere(function($q) use ($validated) {
                              $q->where('date_debut', '<=', $validated['date_debut'])
                                ->where('date_fin', '>=', $validated['date_fin']);
                          });
                })
                ->exists();

            if ($reservationsExistantes) {
                $erreurs[] = "L'objet \"{$objet->nom}\" n'est pas disponible pour ces dates.";
                continue;
            }

            // Créer la réservation
            $reservationData = [
                'groupe_reservation_id' => $groupeReservationId,
                'objet_id' => $objet->id,
                'nom' => $validated['nom'],
                'prenoms' => $validated['prenoms'],
                'email' => $validated['email'],
                'telephone' => $validated['telephone'],
                'date_debut' => $validated['date_debut'],
                'date_fin' => $validated['date_fin'],
                'message' => $validated['message'] ?? null,
                'statut' => 'en_attente',
            ];

            // Lier la réservation à l'utilisateur si connecté
            if ($user) {
                $reservationData['user_id'] = $user->id;
            }

            Reservation::create($reservationData);
            $reservationsCreees++;
        }

        if ($reservationsCreees === 0) {
            return back()->withErrors(['date_debut' => implode(' ', $erreurs)])->withInput();
        }

        $message = "Vos demandes de réservation ({$reservationsCreees} objet(s)) ont été envoyées avec succès. Vous recevrez une confirmation par email.";
        if (!empty($erreurs)) {
            $message .= " Note : " . count($erreurs) . " objet(s) n'ont pas pu être réservés : " . implode(' ', $erreurs);
        }
        if (!$user && $creerCompte) {
            $message = 'Votre compte a été créé et vos demandes de réservation ont été envoyées avec succès. Vous êtes maintenant connecté.';
        }

        return redirect()->route('public.objets.index')
            ->with('success', $message);
    }
}
