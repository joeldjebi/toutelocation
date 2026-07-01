<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Categorie::withCount('objets');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nom', 'like', "%{$search}%");
        }

        // Tri
        $sortBy = $request->get('sort_by', 'nom');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $categories = $query->paginate(20);

        return view('super-admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('super-admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:categories,nom',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:2048',
        ], [
            'nom.required' => 'Le nom de la catégorie est requis.',
            'nom.unique' => 'Une catégorie avec ce nom existe déjà.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'image.image' => 'Le fichier doit être une image.',
            'image.max' => 'L\'image ne peut pas dépasser 2MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.categories.create')
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'nom' => $request->nom,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/categories'), $imageName);
            $data['image'] = 'images/categories/' . $imageName;
        }

        $categorie = Categorie::create($data);

        return redirect()->route('super-admin.categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categorie $category)
    {
        $category->load(['objets.admin', 'objets.categorie']);
        
        $stats = [
            'total_objets' => $category->objets()->count(),
            'objets_disponibles' => $category->objets()->where('disponible', true)->count(),
        ];

        return view('super-admin.categories.show', compact('category', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categorie $category)
    {
        return view('super-admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categorie $category)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:categories,nom,' . $category->id,
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:2048',
        ], [
            'nom.required' => 'Le nom de la catégorie est requis.',
            'nom.unique' => 'Une catégorie avec ce nom existe déjà.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'image.image' => 'Le fichier doit être une image.',
            'image.max' => 'L\'image ne peut pas dépasser 2MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.categories.edit', $category)
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'nom' => $request->nom,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($category->image && file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }
            
            // Sauvegarder la nouvelle image
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/categories'), $imageName);
            $data['image'] = 'images/categories/' . $imageName;
        }

        $category->update($data);

        return redirect()->route('super-admin.categories.index')
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $category)
    {
        // Vérifier si la catégorie est utilisée par des objets
        $objetsCount = $category->objets()->count();
        
        if ($objetsCount > 0) {
            return redirect()->route('super-admin.categories.index')
                ->with('error', "Impossible de supprimer cette catégorie car elle est utilisée par {$objetsCount} objet(s). Veuillez d'abord supprimer ou modifier les objets associés.");
        }

        try {
            // Supprimer l'image si elle existe
            if ($category->image && file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }
            
            $category->delete();
            
            return redirect()->route('super-admin.categories.index')
                ->with('success', 'Catégorie supprimée avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.categories.index')
                ->with('error', 'Une erreur est survenue lors de la suppression de la catégorie.');
        }
    }
}
