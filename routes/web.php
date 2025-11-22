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
use App\Http\Controllers\Public\ObjetController as PublicObjetController;
use App\Http\Controllers\Public\AuthController as PublicAuthController;
use App\Http\Controllers\Public\UserController;
use App\Http\Controllers\Public\LitigeController as PublicLitigeController;
use App\Http\Controllers\Public\AvisController;
use App\Http\Controllers\Public\ContactController;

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

    // Routes pour les litiges
    Route::get('/litiges', [AdminLitigeController::class, 'index'])->name('admin.litiges.index');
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
    Route::patch('/factures/{facture}/statut', [FactureController::class, 'updateStatut'])->name('admin.factures.updateStatut');

    // Routes pour le profil
    Route::get('/profil', [ProfileController::class, 'profile'])->name('admin.profile.index');
    Route::patch('/profil', [ProfileController::class, 'updateProfile'])->name('admin.profile.update');
    Route::get('/changer-mot-de-passe', [ProfileController::class, 'showChangePasswordForm'])->name('admin.profile.change-password');
    Route::patch('/changer-mot-de-passe', [ProfileController::class, 'updatePassword'])->name('admin.profile.password.update');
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
Route::get('/objets/{objet}', [PublicObjetController::class, 'show'])->name('public.objets.show');
Route::get('/objets/{objet}/reservation', [PublicObjetController::class, 'reservation'])->name('public.objets.reservation');
Route::post('/objets/{objet}/reservation', [PublicObjetController::class, 'storeReservation'])->name('public.objets.reservation.store');
Route::get('/objets/reservation/multiple', [PublicObjetController::class, 'reservationMultiple'])->name('public.objets.reservation.multiple');
Route::post('/objets/reservation/multiple', [PublicObjetController::class, 'storeReservationMultiple'])->name('public.objets.reservation.multiple.store');

// Route contact
Route::get('/contact', [ContactController::class, 'index'])->name('public.contact.index');
Route::post('/contact', [ContactController::class, 'send'])->name('public.contact.send');

// Routes protégées utilisateur (nécessitent l'authentification)
Route::middleware('auth')->group(function () {
    Route::get('/mon-espace', [UserController::class, 'dashboard'])->name('public.user.dashboard');
    Route::get('/mes-reservations', [UserController::class, 'reservations'])->name('public.user.reservations');
    Route::get('/mon-profil', [UserController::class, 'profile'])->name('public.user.profile');
    Route::patch('/mon-profil', [UserController::class, 'updateProfile'])->name('public.user.profile.update');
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
});
