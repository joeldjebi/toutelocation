<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Avis::with(['objet.categorie', 'objet.admin', 'user', 'reservation']);

        // Filtre par objet
        if ($request->filled('objet_id')) {
            $query->where('objet_id', $request->objet_id);
        }

        // Filtre par note
        if ($request->filled('note')) {
            $query->where('note', $request->note);
        }

        // Filtre par statut d'approbation
        if ($request->filled('approuve')) {
            $query->where('approuve', $request->approuve == '1');
        }

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('commentaire', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('prenoms', 'like', "%{$search}%");
                  })
                  ->orWhereHas('objet', function($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%");
                  });
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $avis = $query->paginate(20);

        // Statistiques
        $stats = [
            'total' => Avis::count(),
            'approuves' => Avis::where('approuve', true)->count(),
            'en_attente' => Avis::where('approuve', false)->count(),
            'note_moyenne' => Avis::avg('note'),
        ];

        return view('super-admin.avis.index', compact('avis', 'stats'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Avis $avi)
    {
        $avi->load(['objet.categorie', 'objet.admin', 'user', 'reservation']);
        
        return view('super-admin.avis.show', compact('avi'));
    }
}
