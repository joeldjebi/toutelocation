<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\TypeLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TypeLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = TypeLocation::withCount('objets');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nom', 'like', "%{$search}%");
        }

        // Tri
        $sortBy = $request->get('sort_by', 'nom');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $typesLocation = $query->paginate(20);

        return view('super-admin.types-location.index', compact('typesLocation'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('super-admin.types-location.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:types_location,nom',
            'description' => 'nullable|string|max:1000',
        ], [
            'nom.required' => 'Le nom du type de location est requis.',
            'nom.unique' => 'Un type de location avec ce nom existe déjà.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.types-location.create')
                ->withErrors($validator)
                ->withInput();
        }

        $typeLocation = TypeLocation::create([
            'nom' => $request->nom,
            'description' => $request->description,
        ]);

        return redirect()->route('super-admin.types-location.index')
            ->with('success', 'Type de location créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TypeLocation $typesLocation)
    {
        $typesLocation->load(['objets.admin']);
        
        $stats = [
            'total_objets' => $typesLocation->objets()->count(),
        ];

        return view('super-admin.types-location.show', compact('typesLocation', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TypeLocation $typesLocation)
    {
        return view('super-admin.types-location.edit', compact('typesLocation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TypeLocation $typesLocation)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:types_location,nom,' . $typesLocation->id,
            'description' => 'nullable|string|max:1000',
        ], [
            'nom.required' => 'Le nom du type de location est requis.',
            'nom.unique' => 'Un type de location avec ce nom existe déjà.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.types-location.edit', $typesLocation)
                ->withErrors($validator)
                ->withInput();
        }

        $typesLocation->update([
            'nom' => $request->nom,
            'description' => $request->description,
        ]);

        return redirect()->route('super-admin.types-location.index')
            ->with('success', 'Type de location mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TypeLocation $typesLocation)
    {
        // Vérifier si le type de location est utilisé par des objets
        $objetsCount = $typesLocation->objets()->count();
        
        if ($objetsCount > 0) {
            return redirect()->route('super-admin.types-location.index')
                ->with('error', "Impossible de supprimer ce type de location car il est utilisé par {$objetsCount} objet(s).");
        }

        try {
            $typesLocation->delete();
            
            return redirect()->route('super-admin.types-location.index')
                ->with('success', 'Type de location supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.types-location.index')
                ->with('error', 'Une erreur est survenue lors de la suppression du type de location.');
        }
    }
}
