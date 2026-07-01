<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LoueurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Admin::query();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenoms', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nom_structure', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $loueurs = $query->withCount('objets')->paginate(20);

        // Ajouter le count des réservations pour chaque loueur
        foreach ($loueurs as $loueur) {
            $loueur->reservations_count = Reservation::whereHas('objet', function($q) use ($loueur) {
                $q->where('admin_id', $loueur->id);
            })->count();
        }

        return view('super-admin.loueurs.index', compact('loueurs'));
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
    public function show(Admin $loueur)
    {
        $loueur->load(['objets.categorie', 'litiges']);

        // Compter les réservations via les objets
        $totalReservations = Reservation::whereHas('objet', function($q) use ($loueur) {
            $q->where('admin_id', $loueur->id);
        })->count();

        $reservationsActives = Reservation::whereHas('objet', function($q) use ($loueur) {
            $q->where('admin_id', $loueur->id);
        })->whereIn('statut', ['confirmee', 'en_cours'])->count();

        $stats = [
            'total_objets' => $loueur->objets()->count(),
            'objets_actifs' => $loueur->objets()->where('disponible', true)->count(),
            'total_reservations' => $totalReservations,
            'reservations_actives' => $reservationsActives,
            'total_litiges' => $loueur->litiges()->count(),
            'balance' => $loueur->balance,
        ];

        return view('super-admin.loueurs.show', compact('loueur', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $loueur)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $loueur)
    {
        //
    }

    /**
     * Désactive ou active un loueur
     */
    public function toggleActif(Admin $loueur)
    {
        // Ne pas permettre de désactiver un super-admin
        if ($loueur->is_super_admin) {
            return redirect()->route('super-admin.loueurs.index')
                ->with('error', 'Impossible de désactiver un super-admin');
        }

        $loueur->actif = !$loueur->actif;
        $loueur->save();

        $message = $loueur->actif 
            ? 'Loueur activé avec succès' 
            : 'Loueur désactivé avec succès';

        return redirect()->route('super-admin.loueurs.index')
            ->with('success', $message);
    }

    /**
     * Supprime un loueur
     */
    public function destroy(Admin $loueur)
    {
        // Ne pas permettre de supprimer un super-admin
        if ($loueur->is_super_admin) {
            return redirect()->route('super-admin.loueurs.index')
                ->with('error', 'Impossible de supprimer un super-admin');
        }

        // Charger les objets du loueur
        $loueur->load('objets');

        // Supprimer les images des objets du loueur
        foreach ($loueur->objets as $objet) {
            if ($objet->image && strpos($objet->image, 'images/objets/') !== false) {
                $imagePath = public_path($objet->image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            } elseif ($objet->image && Storage::disk('public')->exists($objet->image)) {
                Storage::disk('public')->delete($objet->image);
            }
        }

        $loueur->delete();

        return redirect()->route('super-admin.loueurs.index')
            ->with('success', 'Loueur supprimé avec succès');
    }
}
