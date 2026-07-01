<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SousCategorie;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SousCategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SousCategorie::with(['categorie'])->withCount('objets');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhereHas('categorie', function($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%");
                  });
            });
        }

        // Filtre par catégorie
        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'nom');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $sousCategories = $query->paginate(20);
        $categories = Categorie::orderBy('nom')->get();

        return view('super-admin.sous-categories.index', compact('sousCategories', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categorie::orderBy('nom')->get();
        return view('super-admin.sous-categories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'categorie_id' => 'required|exists:categories,id',
        ], [
            'nom.required' => 'Le nom de la sous-catégorie est requis.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'categorie_id.required' => 'La catégorie est requise.',
            'categorie_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
        ]);

        // Vérifier l'unicité du nom dans la même catégorie
        $validator->after(function ($validator) use ($request) {
            $exists = SousCategorie::where('nom', $request->nom)
                ->where('categorie_id', $request->categorie_id)
                ->exists();

            if ($exists) {
                $validator->errors()->add('nom', 'Une sous-catégorie avec ce nom existe déjà dans cette catégorie.');
            }
        });

        if ($validator->fails()) {
            return redirect()->route('super-admin.sous-categories.create')
                ->withErrors($validator)
                ->withInput();
        }

        $sousCategorie = SousCategorie::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'categorie_id' => $request->categorie_id,
        ]);

        return redirect()->route('super-admin.sous-categories.index')
            ->with('success', 'Sous-catégorie créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SousCategorie $sousCategorie)
    {
        $sousCategorie->load(['categorie', 'objets.admin', 'objets.categorie']);

        $stats = [
            'total_objets' => $sousCategorie->objets()->count(),
            'objets_disponibles' => $sousCategorie->objets()->where('disponible', true)->count(),
        ];

        return view('super-admin.sous-categories.show', compact('sousCategorie', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SousCategorie $sousCategorie)
    {
        $categories = Categorie::orderBy('nom')->get();
        return view('super-admin.sous-categories.edit', compact('sousCategorie', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SousCategorie $sousCategorie)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'categorie_id' => 'required|exists:categories,id',
        ], [
            'nom.required' => 'Le nom de la sous-catégorie est requis.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'categorie_id.required' => 'La catégorie est requise.',
            'categorie_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
        ]);

        // Vérifier l'unicité du nom dans la même catégorie (en excluant la sous-catégorie actuelle)
        $validator->after(function ($validator) use ($request, $sousCategorie) {
            $exists = SousCategorie::where('nom', $request->nom)
                ->where('categorie_id', $request->categorie_id)
                ->where('id', '!=', $sousCategorie->id)
                ->exists();

            if ($exists) {
                $validator->errors()->add('nom', 'Une sous-catégorie avec ce nom existe déjà dans cette catégorie.');
            }
        });

        if ($validator->fails()) {
            return redirect()->route('super-admin.sous-categories.edit', $sousCategorie)
                ->withErrors($validator)
                ->withInput();
        }

        $sousCategorie->update([
            'nom' => $request->nom,
            'description' => $request->description,
            'categorie_id' => $request->categorie_id,
        ]);

        return redirect()->route('super-admin.sous-categories.index')
            ->with('success', 'Sous-catégorie mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SousCategorie $sousCategorie)
    {
        // Vérifier si la sous-catégorie est utilisée par des objets
        $objetsCount = $sousCategorie->objets()->count();

        if ($objetsCount > 0) {
            return redirect()->route('super-admin.sous-categories.index')
                ->with('error', "Impossible de supprimer cette sous-catégorie car elle est utilisée par {$objetsCount} objet(s). Veuillez d'abord supprimer ou modifier les objets associés.");
        }

        try {
            $sousCategorie->delete();

            return redirect()->route('super-admin.sous-categories.index')
                ->with('success', 'Sous-catégorie supprimée avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.sous-categories.index')
                ->with('error', 'Une erreur est survenue lors de la suppression de la sous-catégorie.');
        }
    }
}
