<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Objet;
use App\Models\Facture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObjetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Objet::with(['categorie', 'admin', 'ville', 'commune']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtre par catégorie
        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        // Filtre par disponibilité
        if ($request->filled('disponible')) {
            $query->where('disponible', $request->disponible == '1' || $request->disponible == 'true');
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $objets = $query->paginate(20);

        return view('super-admin.objets.index', compact('objets'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Objet $objet)
    {
        $objet->load(['categorie', 'admin', 'ville', 'commune', 'reservations.user']);

        // Calculer les revenus via les factures payées
        $revenusTotaux = Facture::whereHas('reservation', function($q) use ($objet) {
            $q->where('objet_id', $objet->id);
        })->where('statut', 'payee')->sum('montant_total');

        $stats = [
            'total_reservations' => $objet->reservations()->count(),
            'reservations_actives' => $objet->reservations()->whereIn('statut', ['confirmee'])->count(),
            'revenus_totaux' => $revenusTotaux,
        ];

        return view('super-admin.objets.show', compact('objet', 'stats'));
    }

    /**
     * Désactive ou active un objet
     */
    public function toggleDisponible(Objet $objet)
    {
        $objet->disponible = !$objet->disponible;
        $objet->save();

        $message = $objet->disponible 
            ? 'Objet activé avec succès' 
            : 'Objet désactivé avec succès';

        return redirect()->route('super-admin.objets.index')
            ->with('success', $message);
    }

    /**
     * Supprime un objet et son image
     */
    public function destroy(Objet $objet)
    {
        // Supprimer l'image si elle existe
        if ($objet->image) {
            $imagePath = public_path($objet->image);
            // Si l'image est dans images/objets/, la supprimer
            if (file_exists($imagePath) && strpos($objet->image, 'images/objets/') !== false) {
                unlink($imagePath);
            } elseif (Storage::disk('public')->exists($objet->image)) {
                Storage::disk('public')->delete($objet->image);
            }
        }

        $objet->delete();

        return redirect()->route('super-admin.objets.index')
            ->with('success', 'Objet supprimé avec succès');
    }
}
