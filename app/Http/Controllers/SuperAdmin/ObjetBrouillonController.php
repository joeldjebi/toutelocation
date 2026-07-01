<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ObjetBrouillon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObjetBrouillonController extends Controller
{
    /**
     * Affiche la liste des brouillons
     */
    public function index(Request $request)
    {
        $query = ObjetBrouillon::with(['categorie', 'admin']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtre par disponibilité
        if ($request->filled('disponible')) {
            $query->where('disponible', $request->disponible == '1');
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $brouillons = $query->paginate(20);

        return view('super-admin.objet-brouillons.index', compact('brouillons'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $categories = \App\Models\Categorie::orderBy('nom')->get();
        $typesLocation = \App\Models\TypeLocation::orderBy('nom')->get();
        $villes = \App\Models\Ville::orderBy('nom')->get();
        $pays = \App\Models\Pays::orderBy('nom')->get();
        $sousCategories = \App\Models\SousCategorie::orderBy('nom')->get();
        $admins = \App\Models\Admin::orderBy('nom_structure')->get();

        return view('super-admin.objet-brouillons.create', compact('categories', 'typesLocation', 'villes', 'pays', 'sousCategories', 'admins'));
    }

    /**
     * Enregistre un nouveau brouillon
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'nullable|in:objet,service',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'sous_categorie_id' => 'nullable|exists:sous_categories,id',
            'type_location_id' => 'required|exists:types_location,id',
            'prix_location' => 'nullable|numeric|min:0',
            'prix_caution' => 'nullable|numeric|min:0',
            'etat' => 'required_if:type,objet|in:neuf,bon_etat,usage,endommage',
            'localisation' => 'nullable|string|max:255',
            'pays_id' => 'nullable|exists:pays,id',
            'ville_id' => 'nullable|exists:villes,id',
            'commune_id' => 'nullable|exists:communes,id',
            'image' => 'nullable|image|max:2048',
            'admin_id' => 'nullable|exists:admins,id',
        ]);

        // Définir une valeur par défaut pour type si non fourni
        if (!isset($validated['type']) || $validated['type'] === null) {
            $validated['type'] = 'objet';
        }

        // Sous-catégorie optionnelle : chaîne vide → null
        if (array_key_exists('sous_categorie_id', $validated) && $validated['sous_categorie_id'] === '') {
            $validated['sous_categorie_id'] = null;
        }

        // Si c'est un service, définir des valeurs par défaut
        if ($validated['type'] === 'service') {
            $validated['etat'] = 'bon_etat';
            $validated['prix_caution'] = null;
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/objets'), $imageName);
            $validated['image'] = 'images/objets/' . $imageName;
        } elseif ($validated['type'] === 'service') {
            // Si c'est un service et qu'aucune image n'est fournie, utiliser l'image de la catégorie
            $categorie = \App\Models\Categorie::find($request->categorie_id);
            if ($categorie && $categorie->image) {
                $validated['image'] = $categorie->image;
            }
        }

        $validated['disponible'] = $request->has('disponible');

        $brouillon = ObjetBrouillon::create($validated);

        return redirect()->route('super-admin.objet-brouillons.index')
            ->with('success', 'Brouillon créé avec succès');
    }

    /**
     * Affiche les détails d'un brouillon
     */
    public function show(ObjetBrouillon $objetBrouillon)
    {
        $objetBrouillon->load(['admin', 'categorie', 'sousCategorie', 'typeLocation', 'ville', 'commune']);
        return view('super-admin.objet-brouillons.show', compact('objetBrouillon'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(ObjetBrouillon $objetBrouillon)
    {
        $categories = \App\Models\Categorie::orderBy('nom')->get();
        $typesLocation = \App\Models\TypeLocation::orderBy('nom')->get();
        $villes = \App\Models\Ville::orderBy('nom')->get();
        $pays = \App\Models\Pays::orderBy('nom')->get();
        $sousCategories = \App\Models\SousCategorie::orderBy('nom')->get();
        $admins = \App\Models\Admin::orderBy('nom_structure')->get();

        return view('super-admin.objet-brouillons.edit', compact('objetBrouillon', 'categories', 'typesLocation', 'villes', 'pays', 'sousCategories', 'admins'));
    }

    /**
     * Met à jour un brouillon
     */
    public function update(Request $request, ObjetBrouillon $objetBrouillon)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'nullable|in:objet,service',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'sous_categorie_id' => 'nullable|exists:sous_categories,id',
            'type_location_id' => 'required|exists:types_location,id',
            'prix_location' => 'nullable|numeric|min:0',
            'prix_caution' => 'nullable|numeric|min:0',
            'etat' => 'required_if:type,objet|in:neuf,bon_etat,usage,endommage',
            'localisation' => 'nullable|string|max:255',
            'pays_id' => 'nullable|exists:pays,id',
            'ville_id' => 'nullable|exists:villes,id',
            'commune_id' => 'nullable|exists:communes,id',
            'image' => 'nullable|image|max:2048',
            'admin_id' => 'nullable|exists:admins,id',
        ]);

        // Définir une valeur par défaut pour type si non fourni
        if (!isset($validated['type']) || $validated['type'] === null) {
            $validated['type'] = $objetBrouillon->type ?? 'objet';
        }

        // Sous-catégorie optionnelle : chaîne vide → null
        if (array_key_exists('sous_categorie_id', $validated) && $validated['sous_categorie_id'] === '') {
            $validated['sous_categorie_id'] = null;
        }

        // Si c'est un service, définir des valeurs par défaut
        if ($validated['type'] === 'service') {
            $validated['etat'] = 'bon_etat';
            $validated['prix_caution'] = null;
        }

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($objetBrouillon->image && file_exists(public_path($objetBrouillon->image))) {
                unlink(public_path($objetBrouillon->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/objets'), $imageName);
            $validated['image'] = 'images/objets/' . $imageName;
        } elseif ($validated['type'] === 'service' && !$objetBrouillon->image) {
            // Si c'est un service et qu'aucune image n'est fournie, utiliser l'image de la catégorie
            $categorie = \App\Models\Categorie::find($request->categorie_id);
            if ($categorie && $categorie->image) {
                $validated['image'] = $categorie->image;
            }
        }

        $validated['disponible'] = $request->has('disponible');

        $objetBrouillon->update($validated);

        return redirect()->route('super-admin.objet-brouillons.index')
            ->with('success', 'Brouillon mis à jour avec succès');
    }

    /**
     * Supprime un brouillon
     */
    public function destroy(ObjetBrouillon $objetBrouillon)
    {
        // Supprimer l'image si elle existe
        if ($objetBrouillon->image && file_exists(public_path($objetBrouillon->image))) {
            unlink(public_path($objetBrouillon->image));
        }

        $objetBrouillon->delete();

        return redirect()->route('super-admin.objet-brouillons.index')
            ->with('success', 'Brouillon supprimé avec succès');
    }
}