<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ModeleEconomique;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ParametreController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        // Récupérer les paramètres depuis la base de données ou utiliser les valeurs par défaut
        $settings = [
            'min_balance_for_listing' => Setting::get('min_balance_for_listing', config('services.balance.min_balance_for_listing', 5000)),
            'reservation_deduction_percent' => Setting::get('reservation_deduction_percent', config('services.balance.reservation_deduction_percent', 5)),
            'delai_paiement_jours' => Setting::get('delai_paiement_jours', 7),
            'commission_model2_type' => Setting::get('commission_model2_type', 'percent'),
            'commission_model2_valeur' => Setting::get('commission_model2_valeur', 5),
            'proprietaire_peut_changer_modele_economique' => Setting::get('proprietaire_peut_changer_modele_economique', false),
        ];

        $modelesEconomiques = ModeleEconomique::orderBy('id')->get();

        return view('super-admin.parametres.index', compact('settings', 'modelesEconomiques'));
    }

    /**
     * Update settings.
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'min_balance_for_listing' => 'required|numeric|min:0',
            'reservation_deduction_percent' => 'required|numeric|min:0|max:100',
            'delai_paiement_jours' => 'required|integer|min:1|max:90',
            'commission_model2_type' => 'required|in:percent,montant',
            'commission_model2_valeur' => 'required|numeric|min:0',
            'proprietaire_peut_changer_modele_economique' => 'nullable|in:0,1',
            'modeles_economiques' => 'nullable|array',
            'modeles_economiques.*.nom' => 'required_with:modeles_economiques.*.code|string|max:255',
            'modeles_economiques.*.description' => 'nullable|string|max:5000',
            'modeles_economiques.*.ui_class' => 'nullable|string|max:50',
            'modeles_economiques.*.actif' => 'nullable|in:0,1',
        ], [
            'min_balance_for_listing.required' => 'Le solde minimum est requis.',
            'min_balance_for_listing.numeric' => 'Le solde minimum doit être un nombre.',
            'min_balance_for_listing.min' => 'Le solde minimum ne peut pas être négatif.',
            'reservation_deduction_percent.required' => 'Le pourcentage de déduction est requis.',
            'reservation_deduction_percent.numeric' => 'Le pourcentage de déduction doit être un nombre.',
            'reservation_deduction_percent.min' => 'Le pourcentage de déduction ne peut pas être négatif.',
            'reservation_deduction_percent.max' => 'Le pourcentage de déduction ne peut pas dépasser 100%.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.parametres.index')
                ->withErrors($validator)
                ->withInput();
        }

        // Sauvegarder les paramètres
        Setting::set(
            'min_balance_for_listing',
            $request->min_balance_for_listing,
            'float',
            'Balance minimum requise pour publier un objet (en FCFA)'
        );

        Setting::set(
            'reservation_deduction_percent',
            $request->reservation_deduction_percent,
            'float',
            'Pourcentage du prix de location déduit de la balance lors de la confirmation d\'une réservation (modèle 1)'
        );

        Setting::set('delai_paiement_jours', $request->delai_paiement_jours, 'integer', 'Délai de paiement en jours pour le client (modèle 2)');
        Setting::set('commission_model2_type', $request->commission_model2_type, 'string', 'Type commission modèle 2');
        Setting::set('commission_model2_valeur', $request->commission_model2_valeur, 'float', 'Valeur commission modèle 2 (% ou montant FCFA)');
        Setting::set('proprietaire_peut_changer_modele_economique', (bool) $request->proprietaire_peut_changer_modele_economique, 'boolean', 'Autoriser les propriétaires à changer leur modèle économique depuis leur profil');

        // Mettre à jour les modèles économiques (labels + explications)
        $payload = $request->input('modeles_economiques', []);
        foreach ($payload as $code => $data) {
            if (!is_array($data)) {
                continue;
            }
            $nom = $data['nom'] ?? null;
            if (!$nom) {
                continue;
            }
            ModeleEconomique::updateOrCreate(
                ['code' => $code],
                [
                    'nom' => $nom,
                    'description' => $data['description'] ?? null,
                    'ui_class' => $data['ui_class'] ?? null,
                    'actif' => isset($data['actif']) ? (bool) $data['actif'] : false,
                ]
            );
        }

        return redirect()->route('super-admin.parametres.index')
            ->with('success', 'Paramètres mis à jour avec succès');
    }
}
