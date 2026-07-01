<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModeleEconomique;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Affiche le profil de l'admin
     */
    public function profile()
    {
        $admin = Auth::guard('admin')->user();
        $proprietairePeutChangerModeleEco = (bool) \App\Models\Setting::get('proprietaire_peut_changer_modele_economique', false);
        $hasDemandeActiveModeleEco = Reservation::whereHas('objet', function ($q) use ($admin) {
            $q->where('admin_id', $admin->id);
        })->whereIn('statut', ['en_attente', 'en_cours'])->exists();

        $modelesEconomiques = ModeleEconomique::where('actif', true)->orderBy('id')->get();

        return view('admin.profile.index', compact('admin', 'proprietairePeutChangerModeleEco', 'hasDemandeActiveModeleEco', 'modelesEconomiques'));
    }

    /**
     * Met à jour le profil de l'admin
     */
    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $rules = [
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('admins')->ignore($admin->id)],
            'mobile' => 'required|string|max:20',
            'nom_structure' => 'required|string|max:255',
            'adresse' => 'required|string',
        ];

        $proprietairePeutChangerModeleEco = (bool) \App\Models\Setting::get('proprietaire_peut_changer_modele_economique', false);
        $hasDemandeActiveModeleEco = Reservation::whereHas('objet', function ($q) use ($admin) {
            $q->where('admin_id', $admin->id);
        })->whereIn('statut', ['en_attente', 'en_cours'])->exists();

        if ($proprietairePeutChangerModeleEco && !$hasDemandeActiveModeleEco) {
            $allowedCodes = ModeleEconomique::where('actif', true)->pluck('code')->all();
            $allowedCodes = !empty($allowedCodes) ? $allowedCodes : ['commission_prepayee', 'paiement_client'];
            $rules['modele_economique'] = ['nullable', Rule::in($allowedCodes)];
        }

        $validated = $request->validate($rules);

        // Ne pas autoriser un update implicite si la clé n'est pas dans les rules
        $admin->update(collect($validated)->except(['modele_economique'])->all());

        if ($proprietairePeutChangerModeleEco && !$hasDemandeActiveModeleEco && array_key_exists('modele_economique', $validated) && $validated['modele_economique']) {
            $admin->update(['modele_economique' => $validated['modele_economique']]);
        }

        return redirect()->route('admin.profile.index')
            ->with('success', 'Votre profil a été mis à jour avec succès.');
    }

    /**
     * Met à jour uniquement le modèle économique
     */
    public function updateModeleEconomique(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $proprietairePeutChangerModeleEco = (bool) \App\Models\Setting::get('proprietaire_peut_changer_modele_economique', false);
        if (!$proprietairePeutChangerModeleEco) {
            return redirect()->route('admin.profile.index')
                ->with('error', 'Le changement de modèle économique est désactivé par la plateforme.');
        }

        $hasDemandeActiveModeleEco = Reservation::whereHas('objet', function ($q) use ($admin) {
            $q->where('admin_id', $admin->id);
        })->whereIn('statut', ['en_attente', 'en_cours'])->exists();

        if ($hasDemandeActiveModeleEco) {
            return redirect()->route('admin.profile.index')
                ->with('error', 'Vous ne pouvez pas changer votre modèle économique tant qu\'une demande est en attente ou en cours.');
        }

        $allowedCodes = ModeleEconomique::where('actif', true)->pluck('code')->all();
        $allowedCodes = !empty($allowedCodes) ? $allowedCodes : ['commission_prepayee', 'paiement_client'];

        $validated = $request->validate([
            'modele_economique' => ['required', Rule::in($allowedCodes)],
        ]);

        $admin->update(['modele_economique' => $validated['modele_economique']]);

        return redirect()->route('admin.profile.index')
            ->with('success', 'Modèle économique mis à jour avec succès.');
    }

    /**
     * Affiche le formulaire de changement de mot de passe
     */
    public function showChangePasswordForm()
    {
        return view('admin.profile.change-password');
    }

    /**
     * Met à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Vérifier le mot de passe actuel
        if (!Hash::check($validated['current_password'], $admin->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.'])->withInput();
        }

        $admin->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.profile.index')
            ->with('success', 'Votre mot de passe a été modifié avec succès.');
    }
}
