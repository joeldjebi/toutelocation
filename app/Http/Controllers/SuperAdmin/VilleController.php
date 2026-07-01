<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Ville;
use App\Models\Pays;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VilleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Ville::with('pays')->withCount(['communes', 'objets']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhereHas('pays', function($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%");
                  });
            });
        }

        // Filtre par pays
        if ($request->filled('pays_id')) {
            $query->where('pays_id', $request->pays_id);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'nom');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $villes = $query->paginate(20);
        $pays = Pays::orderBy('nom')->get();

        return view('super-admin.villes.index', compact('villes', 'pays'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pays = Pays::orderBy('nom')->get();
        return view('super-admin.villes.create', compact('pays'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:villes,nom',
            'pays_id' => 'nullable|exists:pays,id',
        ], [
            'nom.required' => 'Le nom de la ville est requis.',
            'nom.unique' => 'Une ville avec ce nom existe déjà.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'pays_id.exists' => 'Le pays sélectionné n\'existe pas.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.villes.create')
                ->withErrors($validator)
                ->withInput();
        }

        $ville = Ville::create([
            'nom' => $request->nom,
            'pays_id' => $request->pays_id,
        ]);

        return redirect()->route('super-admin.villes.index')
            ->with('success', 'Ville créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ville $ville)
    {
        $ville->load(['pays', 'communes', 'objets.admin']);
        
        $stats = [
            'total_communes' => $ville->communes()->count(),
            'total_objets' => $ville->objets()->count(),
        ];

        return view('super-admin.villes.show', compact('ville', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ville $ville)
    {
        $pays = Pays::orderBy('nom')->get();
        return view('super-admin.villes.edit', compact('ville', 'pays'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ville $ville)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:villes,nom,' . $ville->id,
            'pays_id' => 'nullable|exists:pays,id',
        ], [
            'nom.required' => 'Le nom de la ville est requis.',
            'nom.unique' => 'Une ville avec ce nom existe déjà.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'pays_id.exists' => 'Le pays sélectionné n\'existe pas.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.villes.edit', $ville)
                ->withErrors($validator)
                ->withInput();
        }

        $ville->update([
            'nom' => $request->nom,
            'pays_id' => $request->pays_id,
        ]);

        return redirect()->route('super-admin.villes.index')
            ->with('success', 'Ville mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ville $ville)
    {
        // Vérifier si la ville est utilisée par des objets ou des communes
        $objetsCount = $ville->objets()->count();
        $communesCount = $ville->communes()->count();
        
        if ($objetsCount > 0 || $communesCount > 0) {
            $message = "Impossible de supprimer cette ville car elle est utilisée par ";
            $parts = [];
            if ($communesCount > 0) {
                $parts[] = "{$communesCount} commune(s)";
            }
            if ($objetsCount > 0) {
                $parts[] = "{$objetsCount} objet(s)";
            }
            $message .= implode(' et ', $parts) . ".";
            
            return redirect()->route('super-admin.villes.index')
                ->with('error', $message);
        }

        try {
            $ville->delete();
            
            return redirect()->route('super-admin.villes.index')
                ->with('success', 'Ville supprimée avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.villes.index')
                ->with('error', 'Une erreur est survenue lors de la suppression de la ville.');
        }
    }
}
