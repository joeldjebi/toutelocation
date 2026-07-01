<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SuperAdmin as SuperAdminModel;
use App\Services\MailjetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\View;

class SuperAdminUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SuperAdminModel::query();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenoms', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $superAdmins = $query->paginate(20);

        return view('super-admin.super-admins.index', compact('superAdmins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('super-admin.super-admins.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = Auth::guard('super_admin')->user();

        // Vérifier que l'utilisateur actuel est un super admin
        if (!$currentUser || ($currentUser->role !== 'super_admin' && !$currentUser->is_proprietaire)) {
            return redirect()->route('super-admin.super-admins.index')
                ->with('error', 'Vous n\'avez pas les permissions nécessaires pour créer un super admin.');
        }

        // Si le rôle demandé est "super_admin", seul le propriétaire peut le créer
        if ($request->role === 'super_admin' && !$currentUser->is_proprietaire) {
            return redirect()->route('super-admin.super-admins.index')
                ->with('error', 'Seul le propriétaire peut créer un autre super admin.');
        }

        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:super_admins,email',
            'role' => 'required|string|in:super_admin,moderateur,auditeur',
        ], [
            'nom.required' => 'Le nom est requis.',
            'prenoms.required' => 'Le prénom est requis.',
            'email.required' => 'L\'email est requis.',
            'email.email' => 'L\'email doit être valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'role.required' => 'Le rôle est requis.',
            'role.in' => 'Le rôle doit être : super_admin, moderateur ou auditeur.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.super-admins.create')
                ->withErrors($validator)
                ->withInput();
        }

        // Générer un mot de passe aléatoire sécurisé (12 caractères alphanumériques)
        // Utilisation de Str::random() qui génère une chaîne aléatoire sécurisée
        $password = Str::random(12);

        $superAdminData = [
            'nom' => $request->nom,
            'prenoms' => $request->prenoms,
            'email' => $request->email,
            'password' => Hash::make($password),
        ];

        // Ajouter le rôle seulement si la colonne existe
        if (\Illuminate\Support\Facades\Schema::hasColumn('super_admins', 'role')) {
            $superAdminData['role'] = $request->role;
        }

        $superAdmin = SuperAdminModel::create($superAdminData);

        // Envoyer l'email avec les identifiants via Mailjet
        $emailSent = false;
        $emailResult = null;

        try {
            $mailjetService = new MailjetService();

            // Préparer les données pour l'email
            $nomComplet = $superAdmin->prenoms . ' ' . $superAdmin->nom;
            $role = ucfirst($superAdmin->role ?? 'moderateur');
            $loginUrl = route('super-admin.login');

            // Générer le contenu HTML
            $htmlContent = View::make('emails.super-admin-credentials', [
                'nom' => $superAdmin->nom,
                'prenoms' => $superAdmin->prenoms,
                'email' => $superAdmin->email,
                'password' => $password,
                'role' => $superAdmin->role ?? 'moderateur',
                'loginUrl' => $loginUrl,
            ])->render();

            // Générer le contenu texte
            $textContent = "Bienvenue sur Toute Location\n\n";
            $textContent .= "Bonjour {$superAdmin->prenoms} {$superAdmin->nom},\n\n";
            $textContent .= "Votre compte Super Admin a été créé avec succès. Voici vos identifiants de connexion :\n\n";
            $textContent .= "Rôle : {$role}\n";
            $textContent .= "URL de connexion : {$loginUrl}\n";
            $textContent .= "Email : {$superAdmin->email}\n";
            $textContent .= "Mot de passe : {$password}\n\n";
            $textContent .= "⚠️ Important : Pour des raisons de sécurité, veuillez changer ce mot de passe après votre première connexion.\n\n";
            $textContent .= "Cordialement,\nL'équipe Toute Location\n";

            // Envoyer l'email via Mailjet
            $emailResult = $mailjetService->sendSimpleEmail(
                $superAdmin->email,
                $nomComplet,
                'Vos identifiants Super Admin - Toute Location',
                $textContent,
                $htmlContent
            );

            if ($emailResult['success']) {
                $emailSent = true;
                \Log::info('Email d\'identifiants envoyé avec succès au super admin via Mailjet: ' . $superAdmin->email);
            } else {
                \Log::error('Erreur lors de l\'envoi de l\'email via Mailjet pour le super admin: ' . $superAdmin->email, [
                    'error' => $emailResult['message'] ?? 'Erreur inconnue',
                    'result' => $emailResult
                ]);
            }
        } catch (\Exception $e) {
            // Log l'erreur détaillée
            \Log::error('Exception lors de l\'envoi de l\'email pour le super admin: ' . $superAdmin->email, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        if ($emailSent) {
            return redirect()->route('super-admin.super-admins.index')
                ->with('success', 'Super admin créé avec succès. Les identifiants ont été envoyés par email à ' . $superAdmin->email . '.');
        } else {
            $errorMessage = $emailResult['message'] ?? 'Erreur inconnue lors de l\'envoi de l\'email';
            return redirect()->route('super-admin.super-admins.index')
                ->with('warning', 'Super admin créé avec succès, mais l\'envoi de l\'email a échoué : ' . $errorMessage . '. Le mot de passe généré est: ' . $password);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(SuperAdminModel $superAdmin)
    {
        return view('super-admin.super-admins.show', compact('superAdmin'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuperAdminModel $superAdmin)
    {
        return view('super-admin.super-admins.edit', compact('superAdmin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuperAdminModel $superAdmin)
    {
        $currentUser = Auth::guard('super_admin')->user();

        // Le propriétaire ne peut être modifié que par lui-même
        if ($superAdmin->is_proprietaire && $superAdmin->id !== $currentUser->id) {
            return redirect()->route('super-admin.super-admins.index')
                ->with('error', 'Le propriétaire ne peut être modifié que par lui-même.');
        }

        // Si le rôle demandé est "super_admin", seul le propriétaire peut l'assigner
        if ($request->role === 'super_admin' && !$currentUser->is_proprietaire) {
            return redirect()->route('super-admin.super-admins.index')
                ->with('error', 'Seul le propriétaire peut assigner le rôle super_admin.');
        }

        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:super_admins,email,' . $superAdmin->id,
            'role' => 'required|string|in:super_admin,moderateur,auditeur',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'nom.required' => 'Le nom est requis.',
            'prenoms.required' => 'Le prénom est requis.',
            'email.required' => 'L\'email est requis.',
            'email.email' => 'L\'email doit être valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'role.required' => 'Le rôle est requis.',
            'role.in' => 'Le rôle doit être : super_admin, moderateur ou auditeur.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('super-admin.super-admins.edit', $superAdmin)
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'nom' => $request->nom,
            'prenoms' => $request->prenoms,
            'email' => $request->email,
        ];

        // Ajouter le rôle seulement si la colonne existe
        if (\Illuminate\Support\Facades\Schema::hasColumn('super_admins', 'role')) {
            $data['role'] = $request->role;
        }

        // Mettre à jour le mot de passe seulement s'il est fourni
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $superAdmin->update($data);

        return redirect()->route('super-admin.super-admins.index')
            ->with('success', 'Super admin mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuperAdminModel $superAdmin)
    {
        // Empêcher la suppression du propriétaire
        if ($superAdmin->is_proprietaire) {
            return redirect()->route('super-admin.super-admins.index')
                ->with('error', 'Le propriétaire ne peut pas être supprimé.');
        }

        // Empêcher la suppression de soi-même
        if ($superAdmin->id === auth('super_admin')->id()) {
            return redirect()->route('super-admin.super-admins.index')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        try {
            $superAdmin->delete();

            return redirect()->route('super-admin.super-admins.index')
                ->with('success', 'Super admin supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.super-admins.index')
                ->with('error', 'Une erreur est survenue lors de la suppression du super admin.');
        }
    }
}
