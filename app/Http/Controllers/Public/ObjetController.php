<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Objet;
use App\Models\PaymentOperator;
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
        // Récupérer le montant minimum de balance depuis la base de données ou la config
        $minBalance = \App\Helpers\SettingHelper::getMinBalanceForListing();
        
        $query = Objet::with(['categorie', 'conditions', 'admin'])
            ->where('disponible', true)
            ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));

        // Filtre par recherche
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }

        // Filtre par catégorie
        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        // Filtre par sous-catégorie
        if ($request->filled('sous_categorie_id')) {
            $query->where('sous_categorie_id', $request->sous_categorie_id);
        }

        // Filtre par type de location
        if ($request->filled('type_location_id')) {
            $query->where('type_location_id', $request->type_location_id);
        }

        // Filtre par prix max
        if ($request->filled('prix_max')) {
            $query->where('prix_location', '<=', $request->prix_max);
        }

        // Filtre par note minimale
        if ($request->filled('note_min')) {
            $query->whereHas('avisApprouves', function($q) use ($request) {
                $q->select('objet_id')
                  ->groupBy('objet_id')
                  ->havingRaw('AVG(note) >= ?', [$request->note_min]);
            });
        }

        // Filtre par date de disponibilité
        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $dateDebut = $request->date_debut;
            $dateFin = $request->date_fin;
            $query->whereDoesntHave('reservations', function($q) use ($dateDebut, $dateFin) {
                $q->where('statut', '!=', 'annulee')
                  ->where(function($query) use ($dateDebut, $dateFin) {
                      $query->whereBetween('date_debut', [$dateDebut, $dateFin])
                            ->orWhereBetween('date_fin', [$dateDebut, $dateFin])
                            ->orWhere(function($q) use ($dateDebut, $dateFin) {
                                $q->where('date_debut', '<=', $dateDebut)
                                  ->where('date_fin', '>=', $dateFin);
                            });
                  });
            });
        }

        // Tri des résultats
        $sort = $request->get('sort', 'recent');
        switch ($sort) {
            case 'prix_croissant':
                $query->orderBy('prix_location', 'asc');
                break;
            case 'prix_decroissant':
                $query->orderBy('prix_location', 'desc');
                break;
            case 'popularite':
                $query->withCount(['reservations' => function($q) {
                    $q->where('statut', '!=', 'annulee');
                }])
                      ->orderBy('reservations_count', 'desc');
                break;
            case 'note':
                $query->withAvg('avisApprouves', 'note')
                      ->orderBy('avis_approuves_avg_note', 'desc');
                break;
            case 'recent':
            default:
                $query->latest();
                break;
        }

        $objets = $query->with('avisApprouves')
        ->paginate(12)->withQueryString();

        // Charger les notes moyennes pour chaque objet
        foreach ($objets->items() as $objet) {
            $objet->note_moyenne = $objet->avisApprouves->avg('note') ?? 0;
            $objet->nombre_avis = $objet->avisApprouves->count();
        }

        // Récupérer toutes les catégories uniques pour le filtre
        $categories = \App\Models\Categorie::whereHas('objets', function($query) use ($minBalance) {
                $query->where('disponible', true)
                      ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));
            })
            ->withCount(['objets' => function($query) use ($minBalance) {
                $query->where('disponible', true)
                      ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));
            }])
            ->orderBy('nom')
            ->get()
            ->unique('nom')
            ->values();

        // Récupérer la catégorie sélectionnée si elle existe
        $categorieSelectionnee = null;
        if ($request->filled('categorie_id')) {
            $categorieSelectionnee = \App\Models\Categorie::find($request->categorie_id);
        }

        // Catégories populaires (top 6)
        $categoriesPopulaires = \App\Models\Categorie::whereHas('objets', function($query) use ($minBalance) {
                $query->where('disponible', true)
                      ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));
            })
            ->withCount(['objets' => function($query) use ($minBalance) {
                $query->where('disponible', true)
                      ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));
            }])
            ->orderBy('objets_count', 'desc')
            ->limit(6)
            ->get();

        // Objets populaires (les plus réservés)
        $objetsPopulaires = Objet::where('disponible', true)
            ->whereHas('admin', fn($q) => $q->canListObjects($minBalance))
            ->withCount(['reservations' => function($query) {
                $query->where('statut', '!=', 'annulee');
            }])
            ->with(['categorie', 'avisApprouves'])
            ->orderBy('reservations_count', 'desc')
            ->limit(8)
            ->get();

        // Calculer les notes pour les objets populaires
        foreach ($objetsPopulaires as $objet) {
            $objet->note_moyenne = $objet->avisApprouves->avg('note') ?? 0;
            $objet->nombre_avis = $objet->avisApprouves->count();
        }

        // Objets récemment ajoutés
        $objetsRecents = Objet::where('disponible', true)
            ->whereHas('admin', fn($q) => $q->canListObjects($minBalance))
            ->with(['categorie', 'avisApprouves'])
            ->latest()
            ->limit(8)
            ->get();

        foreach ($objetsRecents as $objet) {
            $objet->note_moyenne = $objet->avisApprouves->avg('note') ?? 0;
            $objet->nombre_avis = $objet->avisApprouves->count();
        }

        // Témoignages (avis approuvés récents avec commentaires)
        $temoignages = \App\Models\Avis::where('approuve', true)
            ->whereNotNull('commentaire')
            ->where('commentaire', '!=', '')
            ->with(['user', 'objet'])
            ->latest()
            ->limit(6)
            ->get();

        // Si c'est une requête AJAX, retourner JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('public.objets.partials.objets-list', compact('objets'))->render(),
                'pagination' => view('public.objets.partials.pagination', compact('objets'))->render(),
                'total' => $objets->total(),
                'current_page' => $objets->currentPage(),
            ]);
        }

        // Récupérer les types de location
        $typesLocation = \App\Models\TypeLocation::orderBy('nom')->get();

        return view('public.objets.index', compact(
            'objets',
            'categories',
            'typesLocation',
            'categoriesPopulaires',
            'objetsPopulaires',
            'objetsRecents',
            'temoignages',
            'categorieSelectionnee'
        ));
    }

    /**
     * Affiche les objets d'une catégorie
     */
    public function byCategorie(\App\Models\Categorie $categorie, Request $request)
    {
        // Récupérer le montant minimum de balance depuis la base de données ou la config
        $minBalance = \App\Helpers\SettingHelper::getMinBalanceForListing();
        
        $query = Objet::with(['categorie', 'conditions', 'avisApprouves', 'admin'])
            ->where('disponible', true)
            ->where('categorie_id', $categorie->id)
            ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));

        // Filtre par recherche
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }

        // Filtre par prix max
        if ($request->filled('prix_max')) {
            $query->where('prix_location', '<=', $request->prix_max);
        }

        // Filtre par note minimale
        if ($request->filled('note_min')) {
            $query->whereHas('avisApprouves', function($q) use ($request) {
                $q->select('objet_id')
                  ->groupBy('objet_id')
                  ->havingRaw('AVG(note) >= ?', [$request->note_min]);
            });
        }

        // Filtre par date de disponibilité
        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $dateDebut = $request->date_debut;
            $dateFin = $request->date_fin;
            $query->whereDoesntHave('reservations', function($q) use ($dateDebut, $dateFin) {
                $q->where('statut', '!=', 'annulee')
                  ->where(function($query) use ($dateDebut, $dateFin) {
                      $query->whereBetween('date_debut', [$dateDebut, $dateFin])
                            ->orWhereBetween('date_fin', [$dateDebut, $dateFin])
                            ->orWhere(function($q) use ($dateDebut, $dateFin) {
                                $q->where('date_debut', '<=', $dateDebut)
                                  ->where('date_fin', '>=', $dateFin);
                            });
                  });
            });
        }

        // Tri des résultats
        $sort = $request->get('sort', 'recent');
        switch ($sort) {
            case 'prix_croissant':
                $query->orderBy('prix_location', 'asc');
                break;
            case 'prix_decroissant':
                $query->orderBy('prix_location', 'desc');
                break;
            case 'popularite':
                $query->withCount(['reservations' => function($q) {
                    $q->where('statut', '!=', 'annulee');
                }])
                      ->orderBy('reservations_count', 'desc');
                break;
            case 'note':
                $query->withAvg('avisApprouves', 'note')
                      ->orderBy('avis_approuves_avg_note', 'desc');
                break;
            case 'recent':
            default:
                $query->latest();
                break;
        }

        $objets = $query->paginate(12)
        ->withQueryString();

        // Charger les notes moyennes pour chaque objet
        foreach ($objets->items() as $objet) {
            $objet->note_moyenne = $objet->avisApprouves->avg('note') ?? 0;
            $objet->nombre_avis = $objet->avisApprouves->count();
        }

        // Récupérer toutes les catégories pour le filtre
        $categories = \App\Models\Categorie::whereHas('objets', function($query) use ($minBalance) {
                $query->where('disponible', true)
                      ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));
            })
            ->withCount(['objets' => function($query) use ($minBalance) {
                $query->where('disponible', true)
                      ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));
            }])
            ->orderBy('nom')
            ->get()
            ->unique('nom')
            ->values();

        // Statistiques de la catégorie
        $objetsCategorie = $categorie->objets()
            ->where('disponible', true)
            ->whereHas('admin', fn($q) => $q->canListObjects($minBalance))
            ->get();
        $noteMoyenneCategorie = 0;
        $totalNotes = 0;
        $nombreAvis = 0;

        foreach ($objetsCategorie as $objet) {
            $avisCount = $objet->avisApprouves()->count();
            if ($avisCount > 0) {
                $moyenne = $objet->avisApprouves()->avg('note');
                $noteMoyenneCategorie += $moyenne * $avisCount;
                $nombreAvis += $avisCount;
            }
        }

        if ($nombreAvis > 0) {
            $noteMoyenneCategorie = round($noteMoyenneCategorie / $nombreAvis, 1);
        }

        $statsCategorie = [
            'total_objets' => $objets->total(),
            'note_moyenne' => $noteMoyenneCategorie,
        ];

        return view('public.categories.show', compact('categorie', 'objets', 'categories', 'statsCategorie'));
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

        // Récupérer le montant minimum de balance depuis la base de données ou la config
        $minBalance = \App\Helpers\SettingHelper::getMinBalanceForListing();
        
        // Récupérer d'autres objets de la même catégorie
        $objetsSimilaires = Objet::with('categorie')
            ->where('categorie_id', $objet->categorie_id)
            ->where('id', '!=', $objet->id)
            ->where('disponible', true)
            ->whereHas('admin', fn($q) => $q->canListObjects($minBalance))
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

        // Un loueur (admin) ne peut pas réserver ses propres objets
        $admin = Auth::guard('admin')->user();
        if ($admin && (int) $objet->admin_id === (int) $admin->id) {
            return redirect()->route('public.objets.show', $objet)
                ->with('error', 'Vous ne pouvez pas réserver vos propres objets.');
        }

        $objet->load(['categorie', 'conditions', 'admin']);

        $paymentOperators = [];
        if (($objet->admin->modele_economique ?? null) === 'paiement_client') {
            $paymentOperators = PaymentOperator::query()
                ->where('actif', true)
                ->orderBy('code')
                ->get();

            // Fallback en cas de table non initialisée
            if ($paymentOperators->isEmpty()) {
                $paymentOperators = collect([ (object) ['code' => 'wave', 'libelle' => 'Wave', 'actif' => true] ]);
            }
        }

        return view('public.objets.reservation', compact('objet', 'paymentOperators'));
    }

    /**
     * Traite la demande de réservation
     */
    public function storeReservation(Request $request, Objet $objet)
    {
        if (!$objet->disponible) {
            return back()->withErrors(['error' => 'Cet objet n\'est plus disponible.'])->withInput();
        }

        // Un loueur (admin) ne peut pas réserver ses propres objets
        $admin = Auth::guard('admin')->user();
        if ($admin && (int) $objet->admin_id === (int) $admin->id) {
            return back()->withErrors(['error' => 'Vous ne pouvez pas réserver vos propres objets.'])->withInput();
        }

        $user = Auth::guard('web')->user();
        $creerCompte = $request->has('creer_compte') && $request->creer_compte == '1';

        // Règles de validation
        $objet->load('admin');
        $isModel2 = ($objet->admin->modele_economique ?? null) === 'paiement_client';
        $activeOperatorCodes = [];
        if ($isModel2) {
            $activeOperatorCodes = PaymentOperator::query()
                ->where('actif', true)
                ->pluck('code')
                ->map(fn ($c) => (string) $c)
                ->all();

            if (empty($activeOperatorCodes)) {
                $activeOperatorCodes = ['wave'];
            }
        }

        $rules = [
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:20',
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'message' => 'nullable|string',
        ];

        if ($isModel2) {
            $rules['payment_method'] = [
                'required',
                'string',
                'max:30',
                'in:' . implode(',', $activeOperatorCodes),
            ];
        } else {
            $rules['payment_method'] = 'nullable|string|max:30';
        }

        // Si l'utilisateur veut créer un compte, ajouter la validation du mot de passe
        if (!$user && $creerCompte) {
            $rules['password'] = 'required|string|min:8';
        }

        $validated = $request->validate($rules);

        // Si l'utilisateur ou l'admin (client) est connecté, utiliser ses infos
        if ($user) {
            $validated['email'] = $user->email;
        } elseif ($admin) {
            $validated['email'] = $admin->email;
            $validated['nom'] = $admin->nom;
            $validated['prenoms'] = $admin->prenoms;
            $validated['telephone'] = $admin->mobile ?? $request->telephone;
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
            'payment_method' => $validated['payment_method'] ?? null,
        ];

        if ($user) {
            $reservationData['user_id'] = $user->id;
        } elseif ($admin) {
            $reservationData['admin_id'] = $admin->id;
        }

        Reservation::create($reservationData);

        $message = 'Votre demande de réservation a été envoyée avec succès. Vous recevrez une confirmation par email.';
        if ($creerCompte) {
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

        // Récupérer le montant minimum de balance depuis la base de données ou la config
        $minBalance = \App\Helpers\SettingHelper::getMinBalanceForListing();

        $query = Objet::with(['categorie', 'conditions', 'admin'])
            ->whereIn('id', $objetIds)
            ->where('disponible', true)
            ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));

        // Exclure les objets du loueur connecté (il ne peut pas les réserver)
        $admin = Auth::guard('admin')->user();
        if ($admin) {
            $query->where('admin_id', '!=', $admin->id);
        }

        $objets = $query->get();

        if ($objets->isEmpty()) {
            return redirect()->route('public.objets.index')
                ->with('error', $admin ? 'Vous ne pouvez pas réserver vos propres objets. Sélectionnez d\'autres objets.' : 'Aucun objet valide sélectionné.');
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

        // Récupérer le montant minimum de balance depuis la base de données ou la config
        $minBalance = \App\Helpers\SettingHelper::getMinBalanceForListing();

        $query = Objet::whereIn('id', $objetIds)
            ->where('disponible', true)
            ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));

        $admin = Auth::guard('admin')->user();
        if ($admin) {
            $query->where('admin_id', '!=', $admin->id);
        }

        $objets = $query->get();

        if ($objets->isEmpty()) {
            return back()->withErrors(['error' => $admin ? 'Vous ne pouvez pas réserver vos propres objets.' : 'Aucun objet valide sélectionné.'])->withInput();
        }

        $user = Auth::guard('web')->user();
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
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'message' => 'nullable|string',
        ];

        // Si l'utilisateur veut créer un compte, ajouter la validation du mot de passe
        if (!$user && $creerCompte) {
            $rules['password'] = 'required|string|min:8';
        }

        $validated = $request->validate($rules);

        if ($user) {
            $validated['email'] = $user->email;
        } elseif ($admin) {
            $validated['email'] = $admin->email;
            $validated['nom'] = $admin->nom;
            $validated['prenoms'] = $admin->prenoms;
            $validated['telephone'] = $admin->mobile ?? $request->telephone;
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

            if ($user) {
                $reservationData['user_id'] = $user->id;
            } elseif ($admin) {
                $reservationData['admin_id'] = $admin->id;
            }

            Reservation::create($reservationData);
            $reservationsCreees++;
        }

        if ($reservationsCreees === 0) {
            return back()->withErrors(['date_debut' => implode(' ', $erreurs)])->withInput();
        }

        if ($creerCompte) {
            $message = "Votre compte a été créé et vos demandes de réservation ({$reservationsCreees} objet(s)) ont été envoyées avec succès. Vous êtes maintenant connecté. Vous recevrez une confirmation par email.";
        } else {
            $message = "Vos demandes de réservation ({$reservationsCreees} objet(s)) ont été envoyées avec succès. Vous recevrez une confirmation par email.";
        }
        if (!empty($erreurs)) {
            $message .= " Note : " . count($erreurs) . " objet(s) n'ont pas pu être réservés : " . implode(' ', $erreurs);
        }

        return redirect()->route('public.objets.index')
            ->with('success', $message);
    }

    /**
     * Recherche d'objets par image
     */
    public function searchByImage(Request $request)
    {
        $request->validate([
            'search_image' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120', // 5MB max
        ]);

        try {
            // Sauvegarder temporairement l'image
            $image = $request->file('search_image');
            $tempPath = $image->store('temp', 'public');
            $fullPath = storage_path('app/public/' . $tempPath);

            \Illuminate\Support\Facades\Log::info('🔍 Début de la recherche par image', [
                'user_ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'image_name' => $image->getClientOriginalName(),
                'image_size' => $image->getSize(),
                'image_mime' => $image->getMimeType(),
                'additional_filters' => [
                    'search' => $request->get('search'),
                    'categorie_id' => $request->get('categorie_id'),
                    'prix_max' => $request->get('prix_max'),
                    'sort' => $request->get('sort', 'recent')
                ]
            ]);

            // Analyser l'image avec OpenAI Vision
            $openAIService = new \App\Services\OpenAIVisionService();
            $analysisResult = $openAIService->analyzeImage($fullPath);

            $labels = $analysisResult['labels'] ?? [];
            $labelsPrincipaux = $analysisResult['labels_principaux'] ?? [];
            $labelsSecondaires = $analysisResult['labels_secondaires'] ?? [];
            $description = $analysisResult['description'] ?? '';
            $categorieSuggeree = $analysisResult['categorie_suggeree'] ?? '';

            // Si pas de labels principaux, utiliser les labels normaux comme principaux
            if (empty($labelsPrincipaux) && !empty($labels)) {
                $labelsPrincipaux = array_slice($labels, 0, 5);
                $labelsSecondaires = array_slice($labels, 5);
            }

            \Illuminate\Support\Facades\Log::info('✅ Labels détectés par OpenAI Vision', [
                'labels_principaux_count' => count($labelsPrincipaux),
                'labels_principaux' => $labelsPrincipaux,
                'labels_secondaires_count' => count($labelsSecondaires),
                'labels_secondaires' => $labelsSecondaires,
                'description' => $description,
                'categorie_suggeree' => $categorieSuggeree
            ]);

            // Rechercher les objets correspondants avec le nouveau système de scoring
            $objets = $openAIService->searchByLabels($labelsPrincipaux, $labelsSecondaires, $categorieSuggeree);

            // Si aucun résultat, essayer une recherche plus large avec la description
            $minBalance = \App\Helpers\SettingHelper::getMinBalanceForListing();
            if ($objets->isEmpty() && !empty($description)) {
                $objets = Objet::with(['categorie', 'conditions', 'admin'])
                    ->where('disponible', true)
                    ->whereHas('admin', fn($q) => $q->canListObjects($minBalance))
                    ->where(function($q) use ($description) {
                        $words = explode(' ', $description);
                        foreach ($words as $word) {
                            if (strlen($word) > 3) {
                                $q->orWhere('nom', 'like', '%' . $word . '%')
                                  ->orWhere('description', 'like', '%' . $word . '%');
                            }
                        }
                    })
                    ->limit(20)
                    ->get();
            }

            \Illuminate\Support\Facades\Log::info('📊 Résultats de la recherche par image', [
                'total_results' => $objets->count(),
                'objets_ids' => $objets->pluck('id')->toArray(),
                'objets_noms' => $objets->pluck('nom')->toArray()
            ]);

            // Supprimer l'image temporaire
            \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);
            \Illuminate\Support\Facades\Log::info('🗑️ Image temporaire supprimée', ['path' => $fullPath]);

            // Appliquer les filtres supplémentaires si présents
            $query = Objet::with(['categorie', 'conditions', 'admin'])
                ->whereIn('id', $objets->pluck('id'))
                ->where('disponible', true)
                ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));

            // Filtre par catégorie
            if ($request->filled('categorie_id')) {
                $query->where('categorie_id', $request->categorie_id);
            }

            // Filtre par prix max
            if ($request->filled('prix_max')) {
                $query->where('prix_location', '<=', $request->prix_max);
            }

            // Tri
            $sort = $request->get('sort', 'recent');
            switch ($sort) {
                case 'prix_croissant':
                    $query->orderBy('prix_location', 'asc');
                    break;
                case 'prix_decroissant':
                    $query->orderBy('prix_location', 'desc');
                    break;
                case 'popularite':
                    $query->withCount(['reservations' => function($q) {
                        $q->where('statut', '!=', 'annulee');
                    }])->orderBy('reservations_count', 'desc');
                    break;
                case 'note':
                    $query->withAvg('avisApprouves', 'note')
                          ->orderBy('avis_approuves_avg_note', 'desc');
                    break;
                case 'recent':
                default:
                    $query->latest();
                    break;
            }

            $objets = $query->with('avisApprouves')->paginate(12)->withQueryString();

            // Charger les notes moyennes
            foreach ($objets->items() as $objet) {
                $objet->note_moyenne = $objet->avisApprouves->avg('note') ?? 0;
                $objet->nombre_avis = $objet->avisApprouves->count();
            }

            // Récupérer les catégories pour le filtre
            $minBalance = \App\Helpers\SettingHelper::getMinBalanceForListing();
            $categories = \App\Models\Categorie::whereHas('objets', function($query) use ($minBalance) {
                    $query->where('disponible', true)
                          ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));
                })
                ->withCount(['objets' => function($query) use ($minBalance) {
                    $query->where('disponible', true)
                          ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));
                }])
                ->orderBy('nom')
                ->get()
                ->unique('nom')
                ->values();

            // Préparer les labels pour l'affichage
            $searchLabels = !empty($labelsPrincipaux) ? $labelsPrincipaux : $labels;
            $searchLabelsDisplay = array_merge($labelsPrincipaux, $labelsSecondaires);

            // Si c'est une requête AJAX, retourner JSON
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'html' => view('public.objets.partials.objets-list', compact('objets'))->render(),
                    'pagination' => view('public.objets.partials.pagination', compact('objets'))->render(),
                    'total' => $objets->total(),
                    'current_page' => $objets->currentPage(),
                    'searchLabels' => $searchLabelsDisplay,
                    'searchLabelsPrincipaux' => $labelsPrincipaux,
                ]);
            }

            return view('public.objets.index', compact(
                'objets',
                'categories',
                'searchLabels'
            ))->with([
                'searchByImage' => true,
                'searchLabelsPrincipaux' => $labelsPrincipaux,
                'searchLabelsSecondaires' => $labelsSecondaires,
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('❌ Erreur lors de la recherche par image', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Supprimer l'image temporaire en cas d'erreur
            if (isset($tempPath)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);
            }

            return back()->withErrors(['search_image' => 'Erreur lors de l\'analyse de l\'image: ' . $e->getMessage()]);
        }
    }

    /**
     * Récupère les sous-catégories d'une catégorie (AJAX)
     */
    public function getSousCategories(Request $request, $categorieId)
    {
        $sousCategories = \App\Models\SousCategorie::where('categorie_id', $categorieId)
            ->orderBy('nom')
            ->get();

        return response()->json($sousCategories);
    }

    /**
     * Récupère les villes d'un pays (AJAX)
     */
    public function getVilles(Request $request, $paysId)
    {
        $villes = \App\Models\Ville::where('pays_id', $paysId)
            ->orderBy('nom')
            ->get();

        return response()->json($villes);
    }

    /**
     * Récupère les communes d'une ville (AJAX)
     */
    public function getCommunes(Request $request, $villeId)
    {
        $communes = \App\Models\Commune::where('ville_id', $villeId)
            ->orderBy('nom')
            ->get();

        return response()->json($communes);
    }
}