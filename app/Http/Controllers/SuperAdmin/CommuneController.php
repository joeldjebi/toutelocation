<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Commune;
use App\Models\Ville;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommuneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Commune::with(['ville'])->withCount('objets');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nom', 'like', "%{$search}%")
                  ->orWhereHas('ville', function($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%");
                  });
        }

        // Filtre par ville
        if ($request->filled('ville_id')) {
            $query->where('ville_id', $request->ville_id);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'nom');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $communes = $query->paginate(20);
        $villes = Ville::orderBy('nom')->get();

        return view('super-admin.communes.index', compact('communes', 'villes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $villes = Ville::orderBy('nom')->get();
        return view('super-admin.communes.create', compact('villes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'ville_id' => 'required|exists:villes,id',
        ], [
            'nom.required' => 'Le nom de la commune est requis.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'ville_id.required' => 'La ville est requise.',
            'ville_id.exists' => 'La ville sélectionnée n\'existe pas.',
        ]);

        // Vérifier l'unicité du nom dans la même ville
        $validator->after(function ($validator) use ($request) {
            $exists = Commune::where('nom', $request->nom)
                ->where('ville_id', $request->ville_id)
                ->exists();
            
            if ($exists) {
                $validator->errors()->add('nom', 'Une commune avec ce nom existe déjà dans cette ville.');
            }
        });

        if ($validator->fails()) {
            return redirect()->route('super-admin.communes.create')
                ->withErrors($validator)
                ->withInput();
        }

        $commune = Commune::create([
            'nom' => $request->nom,
            'ville_id' => $request->ville_id,
        ]);

        return redirect()->route('super-admin.communes.index')
            ->with('success', 'Commune créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Commune $commune)
    {
        $commune->load(['ville', 'objets.admin']);
        
        $stats = [
            'total_objets' => $commune->objets()->count(),
        ];

        return view('super-admin.communes.show', compact('commune', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Commune $commune)
    {
        $villes = Ville::orderBy('nom')->get();
        return view('super-admin.communes.edit', compact('commune', 'villes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Commune $commune)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'ville_id' => 'required|exists:villes,id',
        ], [
            'nom.required' => 'Le nom de la commune est requis.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'ville_id.required' => 'La ville est requise.',
            'ville_id.exists' => 'La ville sélectionnée n\'existe pas.',
        ]);

        // Vérifier l'unicité du nom dans la même ville (en excluant la commune actuelle)
        $validator->after(function ($validator) use ($request, $commune) {
            $exists = Commune::where('nom', $request->nom)
                ->where('ville_id', $request->ville_id)
                ->where('id', '!=', $commune->id)
                ->exists();
            
            if ($exists) {
                $validator->errors()->add('nom', 'Une commune avec ce nom existe déjà dans cette ville.');
            }
        });

        if ($validator->fails()) {
            return redirect()->route('super-admin.communes.edit', $commune)
                ->withErrors($validator)
                ->withInput();
        }

        $commune->update([
            'nom' => $request->nom,
            'ville_id' => $request->ville_id,
        ]);

        return redirect()->route('super-admin.communes.index')
            ->with('success', 'Commune mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Commune $commune)
    {
        // Vérifier si la commune est utilisée par des objets
        $objetsCount = $commune->objets()->count();
        
        if ($objetsCount > 0) {
            return redirect()->route('super-admin.communes.index')
                ->with('error', "Impossible de supprimer cette commune car elle est utilisée par {$objetsCount} objet(s).");
        }

        try {
            $commune->delete();
            
            return redirect()->route('super-admin.communes.index')
                ->with('success', 'Commune supprimée avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.communes.index')
                ->with('error', 'Une erreur est survenue lors de la suppression de la commune.');
        }
    }
}
