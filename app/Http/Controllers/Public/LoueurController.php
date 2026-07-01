<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

class LoueurController extends Controller
{
    /**
     * Affiche le profil public d'un loueur
     */
    public function show(Admin $admin)
    {
        // Récupérer le montant minimum de balance depuis la base de données ou la config
        $minBalance = \App\Helpers\SettingHelper::getMinBalanceForListing();
        
        // Charger les objets disponibles du loueur
        $objets = $admin->objets()
            ->where('disponible', true)
            ->where('admin_id', $admin->id)
            ->with(['categorie', 'avisApprouves'])
            ->latest()
            ->paginate(12);

        // Calculer les notes moyennes pour chaque objet
        foreach ($objets->items() as $objet) {
            $objet->note_moyenne = $objet->avisApprouves->avg('note') ?? 0;
            $objet->nombre_avis = $objet->avisApprouves->count();
        }

        // Statistiques du loueur
        $stats = [
            'total_objets' => $admin->objets()->where('disponible', true)->count(),
            'note_moyenne' => $this->calculerNoteMoyenne($admin),
            'date_inscription' => $admin->created_at->format('d/m/Y') . ' à ' . $admin->created_at->format('H') . 'h' . $admin->created_at->format('i'),
        ];

        return view('public.loueurs.show', compact('admin', 'objets', 'stats'));
    }

    /**
     * Calcule la note moyenne du loueur basée sur tous ses objets
     */
    private function calculerNoteMoyenne(Admin $admin)
    {
        $objets = $admin->objets()->with('avisApprouves')->get();
        $totalNotes = 0;
        $nombreAvis = 0;

        foreach ($objets as $objet) {
            $avisCount = $objet->avisApprouves->count();
            if ($avisCount > 0) {
                $moyenne = $objet->avisApprouves->avg('note');
                $totalNotes += $moyenne * $avisCount;
                $nombreAvis += $avisCount;
            }
        }

        if ($nombreAvis > 0) {
            return round($totalNotes / $nombreAvis, 1);
        }

        return null;
    }
}
