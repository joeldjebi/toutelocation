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

        return view('admin.objets.index', compact('objets', 'categories'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $categories = \App\Models\Categorie::orderBy('nom')->get();
        return view('admin.objets.create', compact('categories'));
    }

    /**
     * Enregistre un nouvel objet
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'prix_location' => 'required|numeric|min:0',
            'prix_caution' => 'nullable|numeric|min:0',
            'etat' => 'required|in:neuf,bon_etat,usage,endommage',
            'localisation' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('objets', 'public');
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
        $objet->load(['admin', 'categorie', 'conditions']);
        return view('admin.objets.show', compact('objet'));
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

        $categories = \App\Models\Categorie::orderBy('nom')->get();
        $objet->load('conditions');
        return view('admin.objets.edit', compact('objet', 'categories'));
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

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'prix_location' => 'required|numeric|min:0',
            'prix_caution' => 'nullable|numeric|min:0',
            'etat' => 'required|in:neuf,bon_etat,usage,endommage',
            'localisation' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($objet->image) {
                Storage::disk('public')->delete($objet->image);
            }
            $validated['image'] = $request->file('image')->store('objets', 'public');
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

        if ($objet->image) {
            Storage::disk('public')->delete($objet->image);
        }
        $objet->delete();

        return redirect()->route('admin.objets.index')
            ->with('success', 'Objet supprimé avec succès');
    }
}
