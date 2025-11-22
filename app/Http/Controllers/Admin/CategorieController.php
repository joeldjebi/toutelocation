<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    /**
     * Affiche la liste de toutes les catégories (globales)
     */
    public function index(Request $request)
    {
        $query = Categorie::query();

        // Filtre par recherche (nom)
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }

        $categories = $query->orderBy('nom')->paginate(15)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Affiche les détails d'une catégorie
     */
    public function show(Categorie $category)
    {
        // Charger uniquement les objets de l'admin connecté dans cette catégorie
        $category->load(['objets' => function($query) {
            $query->where('admin_id', auth('admin')->id());
        }]);
        
        return view('admin.categories.show', compact('category'));
    }
}
