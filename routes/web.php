<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ObjetController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\ConditionController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\LitigeController as AdminLitigeController;
use App\Http\Controllers\Admin\AvisController as AdminAvisController;
use App\Http\Controllers\Admin\FactureController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\BalanceController;
use App\Http\Controllers\Admin\ReversementController as AdminReversementController;
use App\Http\Controllers\Public\ObjetController as PublicObjetController;
use App\Http\Controllers\Public\AuthController as PublicAuthController;
use App\Http\Controllers\Public\UserController;
use App\Http\Controllers\Public\LitigeController as PublicLitigeController;
use App\Http\Controllers\Public\AvisController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\SuperAdmin\SuperAdminAuthController;
use App\Http\Controllers\SuperAdmin\UserController as SuperAdminUserController;
use App\Http\Controllers\SuperAdmin\LoueurController;
use App\Http\Controllers\SuperAdmin\ObjetController as SuperAdminObjetController;
use App\Http\Controllers\SuperAdmin\ReservationController as SuperAdminReservationController;
use App\Http\Controllers\SuperAdmin\LitigeController as SuperAdminLitigeController;
use App\Http\Controllers\SuperAdmin\AvisController as SuperAdminAvisController;
use App\Http\Controllers\SuperAdmin\CategorieController as SuperAdminCategorieController;
use App\Http\Controllers\SuperAdmin\ParametreController;
use App\Http\Controllers\SuperAdmin\RechargeController as SuperAdminRechargeController;
use App\Http\Controllers\SuperAdmin\VilleController;
use App\Http\Controllers\SuperAdmin\CommuneController;
use App\Http\Controllers\SuperAdmin\TypeLocationController;
use App\Http\Controllers\SuperAdmin\SuperAdminUserController as SuperAdminManagementController;
use App\Http\Controllers\SuperAdmin\SousCategorieController;
use App\Http\Controllers\SuperAdmin\PaysController;
use App\Http\Controllers\SuperAdmin\ObjetBrouillonController;
use App\Http\Controllers\SuperAdmin\PaymentOperatorController;

// Routes d'authentification admin (accessibles sans authentification)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('admin.register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
});

// Routes protégées admin (nécessitent l'authentification)
Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/', [HomeController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/dashboard', [HomeController::class, 'dashboard']);
    // Routes catégories (lecture seule pour les admins)
    Route::get('/categories', [CategorieController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/{category}', [CategorieController::class, 'show'])->name('admin.categories.show');
    Route::resource('objets', ObjetController::class)->names([
        'index' => 'admin.objets.index',
        'create' => 'admin.objets.create',
        'store' => 'admin.objets.store',
        'show' => 'admin.objets.show',
        'edit' => 'admin.objets.edit',
        'update' => 'admin.objets.update',
        'destroy' => 'admin.objets.destroy',
    ]);
    Route::get('/objets/villes/{ville}/communes', [ObjetController::class, 'getCommunes'])->name('admin.objets.communes');
    Route::get('/objets/categories/{categorie}/sous-categories', [ObjetController::class, 'getSousCategories'])->name('admin.objets.sous-categories');
    Route::get('/objets/pays/{pays}/villes', [ObjetController::class, 'getVilles'])->name('admin.objets.villes');

    // Routes pour les conditions des objets
    Route::prefix('objets/{objet}')->group(function () {
        Route::resource('conditions', ConditionController::class)->names([
            'index' => 'admin.objets.conditions.index',
            'create' => 'admin.objets.conditions.create',
            'store' => 'admin.objets.conditions.store',
            'edit' => 'admin.objets.conditions.edit',
            'update' => 'admin.objets.conditions.update',
            'destroy' => 'admin.objets.conditions.destroy',
        ]);
    });

    // Routes pour les réservations
    Route::get('/reservations', [ReservationController::class, 'index'])->name('admin.reservations.index');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('admin.reservations.show');
    Route::patch('/reservations/{reservation}/statut', [ReservationController::class, 'updateStatut'])->name('admin.reservations.updateStatut');
    Route::patch('/reservations/{reservation}/confirmer-reception', [ReservationController::class, 'confirmerReception'])->name('admin.reservations.confirmerReception');
    Route::patch('/reservations/{reservation}/cloturer-par-proprietaire', [ReservationController::class, 'cloturerParProprietaire'])->name('admin.reservations.cloturerParProprietaire');
    Route::post('/reservations/{reservation}/verifier-paiement-client', [ReservationController::class, 'verifierPaiementClient'])->name('admin.reservations.verifierPaiementClient');

    // Routes pour les litiges
    Route::get('/litiges', [AdminLitigeController::class, 'index'])->name('admin.litiges.index');
    Route::get('/litiges/create', [AdminLitigeController::class, 'create'])->name('admin.litiges.create');
    Route::post('/litiges', [AdminLitigeController::class, 'store'])->name('admin.litiges.store');
    Route::get('/litiges/{litige}', [AdminLitigeController::class, 'show'])->name('admin.litiges.show');
    Route::patch('/litiges/{litige}/statut', [AdminLitigeController::class, 'updateStatut'])->name('admin.litiges.updateStatut');
    Route::post('/litiges/{litige}/message', [AdminLitigeController::class, 'addMessage'])->name('admin.litiges.addMessage');
    Route::patch('/litiges/{litige}/resoudre', [AdminLitigeController::class, 'resoudre'])->name('admin.litiges.resoudre');

    // Routes pour les avis
    Route::get('/avis', [AdminAvisController::class, 'index'])->name('admin.avis.index');
    Route::patch('/avis/{avis}/toggle-approuve', [AdminAvisController::class, 'toggleApprouve'])->name('admin.avis.toggleApprouve');
    Route::delete('/avis/{avis}', [AdminAvisController::class, 'destroy'])->name('admin.avis.destroy');

    // Routes pour les factures
    Route::get('/factures', [FactureController::class, 'index'])->name('admin.factures.index');
    Route::get('/factures/create', [FactureController::class, 'create'])->name('admin.factures.create');
    Route::post('/factures', [FactureController::class, 'store'])->name('admin.factures.store');
    Route::get('/factures/{facture}', [FactureController::class, 'show'])->name('admin.factures.show');
    Route::get('/factures/{facture}/download', [FactureController::class, 'download'])->name('admin.factures.download');
    Route::patch('/factures/{facture}/statut', [FactureController::class, 'updateStatut'])->name('admin.factures.updateStatut');

    // Routes pour le profil
    Route::get('/profil', [ProfileController::class, 'profile'])->name('admin.profile.index');
    Route::patch('/profil', [ProfileController::class, 'updateProfile'])->name('admin.profile.update');
    Route::patch('/profil/modele-economique', [ProfileController::class, 'updateModeleEconomique'])->name('admin.profile.modele-economique.update');
    Route::get('/changer-mot-de-passe', [ProfileController::class, 'showChangePasswordForm'])->name('admin.profile.change-password');
    Route::patch('/changer-mot-de-passe', [ProfileController::class, 'updatePassword'])->name('admin.profile.password.update');

    // Routes pour la balance
    Route::get('/recharger-balance', [BalanceController::class, 'recharge'])->name('admin.balance.recharge');
    Route::post('/recharger-balance', [BalanceController::class, 'processRecharge'])->name('admin.balance.recharge.process');
    Route::get('/balance/historique', [BalanceController::class, 'history'])->name('admin.balance.history');
    Route::get('/balance/transaction/{transactionId}/status', [BalanceController::class, 'checkPaymentStatus'])->name('admin.balance.transaction.status');

    // Reversements (virements)
    Route::get('/reversements', [AdminReversementController::class, 'index'])->name('admin.reversements.index');
});

// Callbacks de paiement (accessibles sans authentification pour Jeko)
Route::prefix('admin/balance/payment')->group(function () {
    Route::get('/success', [\App\Http\Controllers\Admin\BalanceController::class, 'paymentSuccess'])->name('admin.balance.payment.success');
    Route::get('/error', [\App\Http\Controllers\Admin\BalanceController::class, 'paymentError'])->name('admin.balance.payment.error');
});

// Routes d'authentification super admin (accessibles sans authentification)
Route::prefix('super-admin')->group(function () {
    Route::get('/login', [SuperAdminAuthController::class, 'showLoginForm'])->name('super-admin.login');
    Route::post('/login', [SuperAdminAuthController::class, 'login']);
    Route::post('/logout', [SuperAdminAuthController::class, 'logout'])->name('super-admin.logout');
});

// Routes Super Admin (nécessitent authentification super_admin)
Route::prefix('super-admin')->middleware(['auth:super_admin', 'super.admin'])->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('super-admin.dashboard');

    // Gestion globale
    Route::resource('users', SuperAdminUserController::class)->names([
        'index' => 'super-admin.users.index',
        'show' => 'super-admin.users.show',
        'destroy' => 'super-admin.users.destroy',
    ])->only(['index', 'show', 'destroy']);

    Route::post('users/{user}/toggle-actif', [SuperAdminUserController::class, 'toggleActif'])
        ->name('super-admin.users.toggle-actif');

    Route::resource('loueurs', LoueurController::class)->names([
        'index' => 'super-admin.loueurs.index',
        'show' => 'super-admin.loueurs.show',
        'destroy' => 'super-admin.loueurs.destroy',
    ])->only(['index', 'show', 'destroy']);

    Route::post('loueurs/{loueur}/toggle-actif', [LoueurController::class, 'toggleActif'])
        ->name('super-admin.loueurs.toggle-actif');

    Route::resource('objets', SuperAdminObjetController::class)->names([
        'index' => 'super-admin.objets.index',
        'show' => 'super-admin.objets.show',
        'destroy' => 'super-admin.objets.destroy',
    ])->only(['index', 'show', 'destroy']);

    Route::post('objets/{objet}/toggle-disponible', [SuperAdminObjetController::class, 'toggleDisponible'])
        ->name('super-admin.objets.toggle-disponible');

    Route::resource('objet-brouillons', ObjetBrouillonController::class)->names([
        'index' => 'super-admin.objet-brouillons.index',
        'create' => 'super-admin.objet-brouillons.create',
        'store' => 'super-admin.objet-brouillons.store',
        'show' => 'super-admin.objet-brouillons.show',
        'edit' => 'super-admin.objet-brouillons.edit',
        'update' => 'super-admin.objet-brouillons.update',
        'destroy' => 'super-admin.objet-brouillons.destroy',
    ]);

    Route::resource('reservations', SuperAdminReservationController::class)->names([
        'index' => 'super-admin.reservations.index',
        'show' => 'super-admin.reservations.show',
    ])->only(['index', 'show']);

    // Modération
    Route::resource('litiges', SuperAdminLitigeController::class)->names([
        'index' => 'super-admin.litiges.index',
        'show' => 'super-admin.litiges.show',
    ])->only(['index', 'show']);

    Route::resource('avis', SuperAdminAvisController::class)->names([
        'index' => 'super-admin.avis.index',
        'show' => 'super-admin.avis.show',
    ])->only(['index', 'show']);

    // Configuration
    Route::resource('categories', SuperAdminCategorieController::class)->names([
        'index' => 'super-admin.categories.index',
        'create' => 'super-admin.categories.create',
        'store' => 'super-admin.categories.store',
        'show' => 'super-admin.categories.show',
        'edit' => 'super-admin.categories.edit',
        'update' => 'super-admin.categories.update',
        'destroy' => 'super-admin.categories.destroy',
    ]);

    Route::resource('sous-categories', SousCategorieController::class)
        ->parameters(['sous-categories' => 'sousCategorie'])
        ->names([
            'index' => 'super-admin.sous-categories.index',
            'create' => 'super-admin.sous-categories.create',
            'store' => 'super-admin.sous-categories.store',
            'show' => 'super-admin.sous-categories.show',
            'edit' => 'super-admin.sous-categories.edit',
            'update' => 'super-admin.sous-categories.update',
            'destroy' => 'super-admin.sous-categories.destroy',
        ]);

    Route::get('/parametres', [ParametreController::class, 'index'])->name('super-admin.parametres.index');
    Route::patch('/parametres', [ParametreController::class, 'update'])->name('super-admin.parametres.update');

    // Moyens de paiement (operateurs) pour le modèle 2
    Route::get('/payment-operateurs', [PaymentOperatorController::class, 'index'])->name('super-admin.payment-operateurs.index');
    Route::patch('/payment-operateurs/{paymentOperator}', [PaymentOperatorController::class, 'update'])->name('super-admin.payment-operateurs.update');

    // Rechargements de balance (modèle 1)
    Route::get('/recharges', [SuperAdminRechargeController::class, 'index'])->name('super-admin.recharges.index');
    Route::get('/recharges/{transaction}', [SuperAdminRechargeController::class, 'show'])->name('super-admin.recharges.show');
    Route::post('/recharges/{transaction}/check-status', [SuperAdminRechargeController::class, 'checkStatus'])->name('super-admin.recharges.checkStatus');
    Route::post('/recharges/{transaction}/reversement-loueur', [SuperAdminRechargeController::class, 'reversementLoueur'])->name('super-admin.recharges.reversementLoueur');
    Route::post('/recharges/{transaction}/reversement-caution', [SuperAdminRechargeController::class, 'reversementCaution'])->name('super-admin.recharges.reversementCaution');
    Route::post('/recharges/{transaction}/reversement-enregistrer', [SuperAdminRechargeController::class, 'enregistrerReversement'])->name('super-admin.recharges.enregistrerReversement');
    Route::post('/recharges/{transaction}/reversements/{reversementOperation}/check-status', [SuperAdminRechargeController::class, 'reversementCheckStatus'])->name('super-admin.recharges.reversementCheckStatus');
    Route::get('/recharges/transfer/success', [SuperAdminRechargeController::class, 'transferSuccess'])->name('super-admin.recharges.transfer.success');
    Route::get('/recharges/transfer/error', [SuperAdminRechargeController::class, 'transferError'])->name('super-admin.recharges.transfer.error');
    // Paiements clients (modèle 2)
    Route::get('/paiements-clients', [SuperAdminRechargeController::class, 'paiementsClients'])->name('super-admin.paiements-clients.index');
    Route::get('/reversements', [SuperAdminController::class, 'reversementsIndex'])->name('super-admin.reversements.index');
    Route::post('/reversements/{reversementOperation}/check-status', [SuperAdminController::class, 'reversementCheckStatus'])->name('super-admin.reversements.check-status');

    // Gestion des pays
    Route::resource('pays', PaysController::class)->names([
        'index' => 'super-admin.pays.index',
        'create' => 'super-admin.pays.create',
        'store' => 'super-admin.pays.store',
        'show' => 'super-admin.pays.show',
        'edit' => 'super-admin.pays.edit',
        'update' => 'super-admin.pays.update',
        'destroy' => 'super-admin.pays.destroy',
    ]);

    // Gestion des villes, communes et types de location
    Route::resource('villes', VilleController::class)->names([
        'index' => 'super-admin.villes.index',
        'create' => 'super-admin.villes.create',
        'store' => 'super-admin.villes.store',
        'show' => 'super-admin.villes.show',
        'edit' => 'super-admin.villes.edit',
        'update' => 'super-admin.villes.update',
        'destroy' => 'super-admin.villes.destroy',
    ]);

    Route::resource('communes', CommuneController::class)->names([
        'index' => 'super-admin.communes.index',
        'create' => 'super-admin.communes.create',
        'store' => 'super-admin.communes.store',
        'show' => 'super-admin.communes.show',
        'edit' => 'super-admin.communes.edit',
        'update' => 'super-admin.communes.update',
        'destroy' => 'super-admin.communes.destroy',
    ]);

    Route::resource('types-location', TypeLocationController::class)->names([
        'index' => 'super-admin.types-location.index',
        'create' => 'super-admin.types-location.create',
        'store' => 'super-admin.types-location.store',
        'show' => 'super-admin.types-location.show',
        'edit' => 'super-admin.types-location.edit',
        'update' => 'super-admin.types-location.update',
        'destroy' => 'super-admin.types-location.destroy',
    ]);

    // Gestion des super admins
    Route::resource('super-admins', SuperAdminManagementController::class)->names([
        'index' => 'super-admin.super-admins.index',
        'create' => 'super-admin.super-admins.create',
        'store' => 'super-admin.super-admins.store',
        'show' => 'super-admin.super-admins.show',
        'edit' => 'super-admin.super-admins.edit',
        'update' => 'super-admin.super-admins.update',
        'destroy' => 'super-admin.super-admins.destroy',
    ]);
});

// Routes d'authentification utilisateur (accessibles sans authentification)
Route::prefix('auth')->group(function () {
    Route::get('/login', [PublicAuthController::class, 'showLoginForm'])->name('public.auth.login');
    Route::post('/login', [PublicAuthController::class, 'login']);
    Route::get('/register', [PublicAuthController::class, 'showRegisterForm'])->name('public.auth.register');
    Route::post('/register', [PublicAuthController::class, 'register']);
    Route::post('/logout', [PublicAuthController::class, 'logout'])->name('public.auth.logout');
});

// Routes publiques
Route::get('/', [PublicObjetController::class, 'index'])->name('public.objets.index');
Route::get('/objets', [PublicObjetController::class, 'index'])->name('public.objets.index');
Route::get('/categories/{categorie}', [PublicObjetController::class, 'byCategorie'])->name('public.categories.show');
Route::get('/objets/{objet}', [PublicObjetController::class, 'show'])->name('public.objets.show');
Route::get('/objets/{objet}/reservation', [PublicObjetController::class, 'reservation'])->name('public.objets.reservation');
Route::post('/objets/{objet}/reservation', [PublicObjetController::class, 'storeReservation'])->name('public.objets.reservation.store');
Route::get('/objets/reservation/multiple', [PublicObjetController::class, 'reservationMultiple'])->name('public.objets.reservation.multiple');
Route::post('/objets/reservation/multiple', [PublicObjetController::class, 'storeReservationMultiple'])->name('public.objets.reservation.multiple.store');
Route::post('/objets/recherche-image', [PublicObjetController::class, 'searchByImage'])->name('public.objets.searchByImage');
Route::get('/objets/categories/{categorie}/sous-categories', [PublicObjetController::class, 'getSousCategories'])->name('public.objets.sous-categories');
Route::get('/objets/pays/{pays}/villes', [PublicObjetController::class, 'getVilles'])->name('public.objets.villes');
Route::get('/objets/villes/{ville}/communes', [PublicObjetController::class, 'getCommunes'])->name('public.objets.communes');

// Route profil loueur
Route::get('/loueurs/{admin}', [\App\Http\Controllers\Public\LoueurController::class, 'show'])->name('public.loueurs.show');

// Callbacks paiement client (modèle 2) - sans auth, redirection Jeko
Route::get('/reservation/payment/success', [\App\Http\Controllers\Public\ReservationPaymentController::class, 'paymentSuccess'])->name('public.reservation.payment.success');
Route::get('/reservation/payment/error', [\App\Http\Controllers\Public\ReservationPaymentController::class, 'paymentError'])->name('public.reservation.payment.error');

// Route contact
Route::get('/contact', [ContactController::class, 'index'])->name('public.contact.index');
Route::post('/contact', [ContactController::class, 'send'])->name('public.contact.send');

// Routes protégées utilisateur (nécessitent l'authentification)
Route::middleware('auth')->group(function () {
    Route::get('/mon-espace', [UserController::class, 'dashboard'])->name('public.user.dashboard');
    Route::get('/mes-reservations', [UserController::class, 'reservations'])->name('public.user.reservations');
    Route::get('/mes-reservations/{reservation}', [UserController::class, 'showReservation'])->name('public.user.reservations.show');
    Route::get('/mes-reservations/{reservation}/reception', [UserController::class, 'receptionForm'])->name('public.user.reservations.reception');
    Route::post('/mes-reservations/{reservation}/reception', [UserController::class, 'storeReception'])->name('public.user.reservations.reception.store');
    Route::get('/mon-profil', [UserController::class, 'profile'])->name('public.user.profile');
    Route::patch('/mon-profil', [UserController::class, 'updateProfile'])->name('public.user.profile.update');
    Route::get('/devenir-proprietaire', [UserController::class, 'devenirProprietaireForm'])->name('public.user.devenir-proprietaire');
    Route::post('/devenir-proprietaire', [UserController::class, 'storeDevenirProprietaire'])->name('public.user.devenir-proprietaire.store');
    Route::get('/changer-mot-de-passe', [UserController::class, 'showChangePasswordForm'])->name('public.user.change-password');
    Route::patch('/changer-mot-de-passe', [UserController::class, 'updatePassword'])->name('public.user.password.update');

    // Routes pour les litiges
    Route::get('/mes-litiges', [PublicLitigeController::class, 'index'])->name('public.litiges.index');
    Route::get('/mes-litiges/create', [PublicLitigeController::class, 'create'])->name('public.litiges.create');
    Route::post('/mes-litiges', [PublicLitigeController::class, 'store'])->name('public.litiges.store');
    Route::get('/mes-litiges/{litige}', [PublicLitigeController::class, 'show'])->name('public.litiges.show');
    Route::post('/mes-litiges/{litige}/message', [PublicLitigeController::class, 'addMessage'])->name('public.litiges.addMessage');

    // Routes pour les avis
    Route::get('/avis/create', [AvisController::class, 'create'])->name('public.avis.create');
    Route::post('/avis', [AvisController::class, 'store'])->name('public.avis.store');

    // Espace propriétaire (dans le même espace client, sans mot de passe)
    Route::prefix('mon-espace/proprietaire')->middleware('user.has.proprietaire')->name('public.user.proprietaire.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Public\ProprietaireController::class, 'dashboard'])->name('dashboard');
        Route::get('/reservations', [\App\Http\Controllers\Public\ProprietaireController::class, 'reservationsIndex'])->name('reservations.index');
        Route::get('/reservations/{reservation}', [\App\Http\Controllers\Public\ProprietaireController::class, 'reservationShow'])->name('reservations.show');
        Route::patch('/reservations/{reservation}/statut', [\App\Http\Controllers\Public\ProprietaireController::class, 'reservationsUpdateStatut'])->name('reservations.updateStatut');
        Route::patch('/reservations/{reservation}/confirmer-reception', [\App\Http\Controllers\Public\ProprietaireController::class, 'confirmerReception'])->name('reservations.confirmerReception');
        Route::patch('/reservations/{reservation}/cloturer-par-proprietaire', [\App\Http\Controllers\Public\ProprietaireController::class, 'cloturerParProprietaire'])->name('reservations.cloturerParProprietaire');
        Route::resource('objets', \App\Http\Controllers\Public\ProprietaireObjetController::class)->names(['index' => 'objets.index', 'create' => 'objets.create', 'store' => 'objets.store', 'show' => 'objets.show', 'edit' => 'objets.edit', 'update' => 'objets.update', 'destroy' => 'objets.destroy']);
        Route::get('/objets/villes/{ville}/communes', [\App\Http\Controllers\Public\ProprietaireObjetController::class, 'getCommunes'])->name('objets.communes');
        Route::get('/objets/categories/{categorie}/sous-categories', [\App\Http\Controllers\Public\ProprietaireObjetController::class, 'getSousCategories'])->name('objets.sous-categories');
        // Factures
        Route::get('/factures', [\App\Http\Controllers\Public\ProprietaireFactureController::class, 'index'])->name('factures.index');
        Route::get('/factures/create', [\App\Http\Controllers\Public\ProprietaireFactureController::class, 'create'])->name('factures.create');
        Route::post('/factures', [\App\Http\Controllers\Public\ProprietaireFactureController::class, 'store'])->name('factures.store');
        Route::get('/factures/{facture}', [\App\Http\Controllers\Public\ProprietaireFactureController::class, 'show'])->name('factures.show');
        Route::get('/factures/{facture}/download', [\App\Http\Controllers\Public\ProprietaireFactureController::class, 'download'])->name('factures.download');
        Route::patch('/factures/{facture}/statut', [\App\Http\Controllers\Public\ProprietaireFactureController::class, 'updateStatut'])->name('factures.updateStatut');
        // Litiges
        Route::get('/litiges', [\App\Http\Controllers\Public\ProprietaireLitigeController::class, 'index'])->name('litiges.index');
        Route::get('/litiges/{litige}', [\App\Http\Controllers\Public\ProprietaireLitigeController::class, 'show'])->name('litiges.show');
        Route::patch('/litiges/{litige}/statut', [\App\Http\Controllers\Public\ProprietaireLitigeController::class, 'updateStatut'])->name('litiges.updateStatut');
        Route::post('/litiges/{litige}/message', [\App\Http\Controllers\Public\ProprietaireLitigeController::class, 'addMessage'])->name('litiges.addMessage');
        Route::patch('/litiges/{litige}/resoudre', [\App\Http\Controllers\Public\ProprietaireLitigeController::class, 'resoudre'])->name('litiges.resoudre');
        // Avis
        Route::get('/avis', [\App\Http\Controllers\Public\ProprietaireAvisController::class, 'index'])->name('avis.index');
        Route::patch('/avis/{avis}/toggle-approuve', [\App\Http\Controllers\Public\ProprietaireAvisController::class, 'toggleApprouve'])->name('avis.toggleApprouve');
        Route::delete('/avis/{avis}', [\App\Http\Controllers\Public\ProprietaireAvisController::class, 'destroy'])->name('avis.destroy');
        // Balance
        Route::get('/recharger-balance', [\App\Http\Controllers\Public\ProprietaireBalanceController::class, 'recharge'])->name('balance.recharge');
        Route::post('/recharger-balance', [\App\Http\Controllers\Public\ProprietaireBalanceController::class, 'processRecharge'])->name('balance.recharge.process');
        Route::get('/balance/historique', [\App\Http\Controllers\Public\ProprietaireBalanceController::class, 'history'])->name('balance.history');
        Route::get('/balance/transaction/{transactionId}/status', [\App\Http\Controllers\Public\ProprietaireBalanceController::class, 'checkPaymentStatus'])->name('balance.transaction.status');
    });
});