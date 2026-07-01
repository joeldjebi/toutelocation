<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Objet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObjetController extends Controller
{
    /**
     * Affiche la liste des objets
     */
    public function index(Request $request)
    {
        $query = Objet::with(['admin', 'categorie'])
            ->where('admin_id', auth('admin')->id());

        // Filtre par recherche (nom)
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }

        // Filtre par catégorie
        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        // Filtre par disponibilité
        if ($request->filled('disponible')) {
            $query->where('disponible', $request->disponible == '1');
        }

        // Filtre par état
        if ($request->filled('etat')) {
            $query->where('etat', $request->etat);
        }

        $objets = $query->with(['avisApprouves', 'avis'])->latest()->paginate(15)->withQueryString();

        // Charger les statistiques d'avis pour chaque objet
        foreach ($objets->items() as $objet) {
            $objet->note_moyenne = $objet->avisApprouves->avg('note') ?? 0;
            $objet->nombre_avis = $objet->avisApprouves->count();
            $objet->nombre_avis_total = $objet->avis->count();
        }

        // Récupérer toutes les catégories pour le filtre
        $categories = \App\Models\Categorie::orderBy('nom')->get();

        // Objets ayant une demande en attente ou en cours (modification/suppression interdite)
        $objetIdsAvecDemandeActive = \App\Models\Reservation::whereIn('statut', ['en_attente', 'en_cours'])
            ->pluck('objet_id')
            ->unique()
            ->values();

        return view('admin.objets.index', compact('objets', 'categories', 'objetIdsAvecDemandeActive'));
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
        
        // Charger les brouillons disponibles pour ce loueur (assignés à lui ou non assignés)
        $brouillons = \App\Models\ObjetBrouillon::where(function($query) {
            $query->where('admin_id', auth('admin')->id())
                  ->orWhereNull('admin_id');
        })->orderBy('created_at', 'desc')->get();
        
        return view('admin.objets.create', compact('categories', 'typesLocation', 'villes', 'pays', 'sousCategories', 'brouillons'));
    }

    /**
     * Enregistre un nouvel objet
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|in:objet,service',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'sous_categorie_id' => 'nullable|exists:sous_categories,id',
            'type_location_id' => 'nullable|exists:types_location,id',
            'prix_location' => 'required|numeric|min:0',
            'prix_caution' => 'nullable|numeric|min:0',
            'etat' => 'required_if:type,objet|in:neuf,bon_etat,usage,endommage',
            'localisation' => 'nullable|string|max:255',
            'pays_id' => 'nullable|exists:pays,id',
            'ville_id' => 'nullable|exists:villes,id',
            'commune_id' => 'nullable|exists:communes,id',
            'image' => 'nullable|image|max:2048',
        ]);

        // Si c'est un service, définir des valeurs par défaut
        if ($request->type === 'service') {
            $validated['etat'] = 'bon_etat'; // Valeur par défaut
            $validated['prix_caution'] = null; // Pas de caution pour les services
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/objets'), $imageName);
            $validated['image'] = 'images/objets/' . $imageName;
        } elseif ($request->type === 'service') {
            // Si c'est un service et qu'aucune image n'est fournie, utiliser l'image de la catégorie
            $categorie = \App\Models\Categorie::find($request->categorie_id);
            if ($categorie && $categorie->image) {
                $validated['image'] = $categorie->image;
            }
        }

        $validated['admin_id'] = auth('admin')->id();
        $validated['disponible'] = $request->has('disponible');

        $objet = Objet::create($validated);

        // Gérer les conditions si elles sont présentes
        if ($request->has('conditions')) {
            $conditionsData = $request->input('conditions', []);
            $ordre = 1;

            foreach ($conditionsData as $conditionData) {
                if (!empty($conditionData['titre'])) {
                    \App\Models\Condition::create([
                        'objet_id' => $objet->id,
                        'titre' => $conditionData['titre'],
                        'description' => $conditionData['description'] ?? null,
                        'ordre' => $conditionData['ordre'] ?? $ordre++,
                        'obligatoire' => isset($conditionData['obligatoire']),
                    ]);
                }
            }
        }

        return redirect()->route('admin.objets.index')
            ->with('success', 'Objet ajouté avec succès');
    }

    /**
     * Affiche les détails d'un objet
     */
    public function show(Objet $objet)
    {
        // Vérifier que l'objet appartient à l'admin connecté
        if ($objet->admin_id !== auth('admin')->id()) {
            abort(403);
        }
        $objet->load(['admin', 'categorie', 'sousCategorie', 'typeLocation', 'ville', 'commune', 'conditions']);
        $peutModifierSupprimer = !$objet->reservations()->whereIn('statut', ['en_attente', 'en_cours'])->exists();
        return view('admin.objets.show', compact('objet', 'peutModifierSupprimer'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(Objet $objet)
    {
        // Vérifier que l'objet appartient à l'admin connecté
        if ($objet->admin_id !== auth('admin')->id()) {
            abort(403);
        }

        if ($objet->reservations()->whereIn('statut', ['en_attente', 'en_cours'])->exists()) {
            return redirect()->route('admin.objets.index')
                ->with('error', 'Cet objet ne peut pas être modifié : une ou plusieurs demandes sont en attente ou en cours.');
        }

        $categories = \App\Models\Categorie::orderBy('nom')->get();
        $typesLocation = \App\Models\TypeLocation::orderBy('nom')->get();
        $villes = \App\Models\Ville::orderBy('nom')->get();
        $pays = \App\Models\Pays::orderBy('nom')->get();
        $sousCategories = \App\Models\SousCategorie::orderBy('nom')->get();
        $objet->load('conditions');
        return view('admin.objets.edit', compact('objet', 'categories', 'typesLocation', 'villes', 'pays', 'sousCategories'));
    }

    /**
     * Met à jour un objet
     */
    public function update(Request $request, Objet $objet)
    {
        // Vérifier que l'objet appartient à l'admin connecté
        if ($objet->admin_id !== auth('admin')->id()) {
            abort(403);
        }

        if ($objet->reservations()->whereIn('statut', ['en_attente', 'en_cours'])->exists()) {
            return redirect()->route('admin.objets.index')
                ->with('error', 'Cet objet ne peut pas être modifié : une ou plusieurs demandes sont en attente ou en cours.');
        }

        $type = $request->input('type', $objet->type);
        $request->merge(['type' => $type]);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'sous_categorie_id' => 'nullable|exists:sous_categories,id',
            'type_location_id' => 'nullable|exists:types_location,id',
            'prix_location' => 'required|numeric|min:0',
            'prix_caution' => 'nullable|numeric|min:0',
            'etat' => 'required_if:type,objet|in:neuf,bon_etat,usage,endommage',
            'localisation' => 'nullable|string|max:255',
            'pays_id' => 'nullable|exists:pays,id',
            'ville_id' => 'nullable|exists:villes,id',
            'commune_id' => 'nullable|exists:communes,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $validated['type'] = $type;

        // Si c'est un service, définir des valeurs par défaut
        if ($type === 'service') {
            $validated['etat'] = 'bon_etat'; // Valeur par défaut
            $validated['prix_caution'] = null; // Pas de caution pour les services
        }

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe (seulement si c'est une image uploadée, pas celle de la catégorie)
            if ($objet->image && strpos($objet->image, 'images/objets/') !== false) {
                $oldImagePath = public_path($objet->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            } elseif ($objet->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($objet->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($objet->image);
            }
            // Sauvegarder la nouvelle image
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/objets'), $imageName);
            $validated['image'] = 'images/objets/' . $imageName;
        } elseif ($type === 'service' && !$objet->image) {
            // Si c'est un service, qu'aucune image n'est fournie et que l'objet n'a pas déjà d'image, utiliser l'image de la catégorie
            $categorie = \App\Models\Categorie::find($request->categorie_id);
            if ($categorie && $categorie->image) {
                $validated['image'] = $categorie->image;
            }
        } elseif ($type === 'service' && $objet->image && strpos($objet->image, 'images/categories/') !== false) {
            // Si l'objet utilise déjà l'image de la catégorie et que la catégorie a changé, mettre à jour
            $categorie = \App\Models\Categorie::find($request->categorie_id);
            if ($categorie && $categorie->image && $categorie->image !== $objet->image) {
                $validated['image'] = $categorie->image;
            }
        }

        $validated['disponible'] = $request->has('disponible');

        $objet->update($validated);

        // Gérer les conditions si elles sont présentes dans la requête
        if ($request->has('conditions')) {
            // Supprimer les anciennes conditions
            $objet->conditions()->delete();

            // Créer les nouvelles conditions
            $conditionsData = $request->input('conditions', []);
            $ordre = 1;

            foreach ($conditionsData as $conditionData) {
                if (!empty($conditionData['titre'])) {
                    \App\Models\Condition::create([
                        'objet_id' => $objet->id,
                        'titre' => $conditionData['titre'],
                        'description' => $conditionData['description'] ?? null,
                        'ordre' => $conditionData['ordre'] ?? $ordre++,
                        'obligatoire' => isset($conditionData['obligatoire']),
                    ]);
                }
            }
        }

        return redirect()->route('admin.objets.index')
            ->with('success', 'Objet modifié avec succès');
    }

    /**
     * Supprime un objet
     */
    public function destroy(Objet $objet)
    {
        // Vérifier que l'objet appartient à l'admin connecté
        if ($objet->admin_id !== auth('admin')->id()) {
            abort(403);
        }

        if ($objet->reservations()->whereIn('statut', ['en_attente', 'en_cours'])->exists()) {
            return redirect()->route('admin.objets.index')
                ->with('error', 'Cet objet ne peut pas être supprimé : une ou plusieurs demandes sont en attente ou en cours.');
        }

        if ($objet->image) {
            $imagePath = public_path($objet->image);
            if (file_exists($imagePath) && strpos($objet->image, 'images/objets/') !== false) {
                unlink($imagePath);
            } elseif (Storage::disk('public')->exists($objet->image)) {
                Storage::disk('public')->delete($objet->image);
            }
        }
        $objet->delete();

        return redirect()->route('admin.objets.index')
            ->with('success', 'Objet supprimé avec succès');
    }

    /**
     * Récupère les communes d'une ville (AJAX)
     */
    public function getCommunes(Request $request, $villeId)
    {
        $communes = \App\Models\Commune::where('ville_id', $villeId)
            ->orderBy('nom')
            ->get();

        return response()->json($communes);
    }

    /**
     * Récupère les sous-catégories d'une catégorie (AJAX)
     */
    public function getSousCategories(Request $request, $categorieId)
    {
        $sousCategories = \App\Models\SousCategorie::where('categorie_id', $categorieId)
            ->orderBy('nom')
            ->get();

        return response()->json($sousCategories);
    }

    /**
     * Récupère les villes d'un pays (AJAX)
     */
    public function getVilles(Request $request, $paysId)
    {
        $villes = \App\Models\Ville::where('pays_id', $paysId)
            ->orderBy('nom')
            ->get();

        return response()->json($villes);
    }
}
