<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenoms', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $users = $query->paginate(20);

        return view('super-admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load(['reservations.objet', 'litiges', 'avis']);
        
        $stats = [
            'total_reservations' => $user->reservations()->count(),
            'reservations_actives' => $user->reservations()->whereIn('statut', ['confirmee', 'en_cours'])->count(),
            'total_litiges' => $user->litiges()->count(),
            'litiges_ouverts' => $user->litiges()->whereIn('statut', ['ouvert', 'en_cours'])->count(),
            'total_avis' => $user->avis()->count(),
        ];

        return view('super-admin.users.show', compact('user', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Désactive ou active un utilisateur
     */
    public function toggleActif(User $user)
    {
        $user->actif = !$user->actif;
        $user->save();

        $message = $user->actif 
            ? 'Utilisateur activé avec succès' 
            : 'Utilisateur désactivé avec succès';

        return redirect()->route('super-admin.users.index')
            ->with('success', $message);
    }

    /**
     * Supprime un utilisateur
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('super-admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès');
    }
}
