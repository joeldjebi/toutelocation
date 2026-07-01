<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Litige;
use Illuminate\Http\Request;

class LitigeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Litige::with(['reservation.objet.categorie', 'reservation.objet.admin', 'user', 'messages' => function($q) {
            $q->latest()->limit(1);
        }]);

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par priorité
        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('sujet', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('prenoms', 'like', "%{$search}%");
                  });
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'date_ouverture');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $litiges = $query->paginate(20);

        // Statistiques
        $stats = [
            'total' => Litige::count(),
            'ouverts' => Litige::where('statut', 'ouvert')->count(),
            'en_cours' => Litige::where('statut', 'en_cours')->count(),
            'resolus' => Litige::where('statut', 'resolu')->count(),
            'urgents' => Litige::where('priorite', 'urgente')->whereIn('statut', ['ouvert', 'en_cours'])->count(),
        ];

        return view('super-admin.litiges.index', compact('litiges', 'stats'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Litige $litige)
    {
        $litige->load(['reservation.objet.categorie', 'reservation.objet.admin', 'user', 'messages.user', 'admin']);
        
        return view('super-admin.litiges.show', compact('litige'));
    }
}
