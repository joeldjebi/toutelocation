<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Objet;
use App\Models\Condition;
use Illuminate\Http\Request;

class ConditionController extends Controller
{
    /**
     * Affiche la liste des conditions d'un objet
     */
    public function index(Objet $objet)
    {
        // Vérifier que l'objet appartient à l'admin
        if ($objet->admin_id !== auth('admin')->id()) {
            abort(403);
        }

        $conditions = $objet->conditions()->orderBy('ordre')->get();
        return view('admin.objets.conditions.index', compact('objet', 'conditions'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create(Objet $objet)
    {
        if ($objet->admin_id !== auth('admin')->id()) {
            abort(403);
        }
        return view('admin.objets.conditions.create', compact('objet'));
    }

    /**
     * Enregistre une nouvelle condition
     */
    public function store(Request $request, Objet $objet)
    {
        if ($objet->admin_id !== auth('admin')->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ordre' => 'nullable|integer|min:0',
        ]);

        $validated['objet_id'] = $objet->id;
        $validated['obligatoire'] = $request->has('obligatoire');
        $validated['ordre'] = $validated['ordre'] ?? ($objet->conditions()->max('ordre') ?? 0) + 1;

        Condition::create($validated);

        return redirect()->route('admin.objets.conditions.index', $objet)
            ->with('success', 'Condition ajoutée avec succès');
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(Objet $objet, Condition $condition)
    {
        if ($objet->admin_id !== auth('admin')->id() || $condition->objet_id !== $objet->id) {
            abort(403);
        }
        return view('admin.objets.conditions.edit', compact('objet', 'condition'));
    }

    /**
     * Met à jour une condition
     */
    public function update(Request $request, Objet $objet, Condition $condition)
    {
        if ($objet->admin_id !== auth('admin')->id() || $condition->objet_id !== $objet->id) {
            abort(403);
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ordre' => 'nullable|integer|min:0',
        ]);

        $validated['obligatoire'] = $request->has('obligatoire');

        $condition->update($validated);

        return redirect()->route('admin.objets.conditions.index', $objet)
            ->with('success', 'Condition modifiée avec succès');
    }

    /**
     * Supprime une condition
     */
    public function destroy(Objet $objet, Condition $condition)
    {
        if ($objet->admin_id !== auth('admin')->id() || $condition->objet_id !== $objet->id) {
            abort(403);
        }

        $condition->delete();

        return redirect()->route('admin.objets.conditions.index', $objet)
            ->with('success', 'Condition supprimée avec succès');
    }
}
