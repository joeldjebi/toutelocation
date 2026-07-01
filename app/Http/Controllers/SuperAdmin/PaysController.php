<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pays;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaysController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pays::withCount('villes');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'nom');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $pays = $query->paginate(20);

        return view('super-admin.pays.index', compact('pays'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('super-admin.pays.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:pays,nom',
            'code' => 'nullable|string|max:10|unique:pays,code',
        ], [
            'nom.required' => 'Le nom du pays est requis.',
            'nom.unique' => 'Un pays avec ce nom existe déjà.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'code.unique' => 'Un pays avec ce code existe déjà.',
            'code.max' => 'Le code ne peut pas dépasser 10 caractères.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.pays.create')
                ->withErrors($validator)
                ->withInput();
        }

        $pays = Pays::create([
            'nom' => $request->nom,
            'code' => $request->code,
        ]);

        return redirect()->route('super-admin.pays.index')
            ->with('success', 'Pays créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pays $pays)
    {
        $pays->load(['villes.communes', 'villes.objets']);
        
        $stats = [
            'total_villes' => $pays->villes()->count(),
            'total_communes' => $pays->villes()->withCount('communes')->get()->sum('communes_count'),
            'total_objets' => $pays->villes()->withCount('objets')->get()->sum('objets_count'),
        ];

        return view('super-admin.pays.show', compact('pays', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pays $pays)
    {
        return view('super-admin.pays.edit', compact('pays'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pays $pays)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:pays,nom,' . $pays->id,
            'code' => 'nullable|string|max:10|unique:pays,code,' . $pays->id,
        ], [
            'nom.required' => 'Le nom du pays est requis.',
            'nom.unique' => 'Un pays avec ce nom existe déjà.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'code.unique' => 'Un pays avec ce code existe déjà.',
            'code.max' => 'Le code ne peut pas dépasser 10 caractères.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.pays.edit', $pays)
                ->withErrors($validator)
                ->withInput();
        }

        $pays->update([
            'nom' => $request->nom,
            'code' => $request->code,
        ]);

        return redirect()->route('super-admin.pays.index')
            ->with('success', 'Pays mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pays $pays)
    {
        // Vérifier si le pays est utilisé par des villes
        $villesCount = $pays->villes()->count();
        
        if ($villesCount > 0) {
            return redirect()->route('super-admin.pays.index')
                ->with('error', "Impossible de supprimer ce pays car il est utilisé par {$villesCount} ville(s). Veuillez d'abord supprimer ou modifier les villes associées.");
        }

        try {
            $pays->delete();
            
            return redirect()->route('super-admin.pays.index')
                ->with('success', 'Pays supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.pays.index')
                ->with('error', 'Une erreur est survenue lors de la suppression du pays.');
        }
    }
}
