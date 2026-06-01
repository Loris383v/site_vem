<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontOffice\FrontController;
use App\Http\Controllers\BackOffice\UserController;
use App\Http\Controllers\BackOffice\ReleveController;
use App\Http\Controllers\BackOffice\LogistiqueController;

/*
|--------------------------------------------------------------------------
| Web Routes (Front-Office)
|--------------------------------------------------------------------------
*/

// Présentation institutionnelle, actualités, rapports et contact
Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/presentation', [FrontController::class, 'presentation'])->name('presentation');
Route::get('/actualites', [FrontController::class, 'actualites'])->name('actualites');
Route::get('/rapports', [FrontController::class, 'rapports'])->name('rapports');
Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontController::class, 'sendContact'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Back-Office Routes (Protégées par authentification)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Tableau de bord
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Gestion des utilisateurs (CRUD)
    Route::resource('users', UserController::class);

    // Gestion des relevés de terrain
    Route::resource('releves', ReleveController::class)->parameters(['releves' => 'releve']);

    // Gestion Logistique (Mouvements, Inventaire, Commandes)
    Route::resource('logistique/mouvements', App\Http\Controllers\BackOffice\MouvementController::class);
    Route::resource('logistique/inventaire', App\Http\Controllers\BackOffice\MaterielController::class)->parameters(['inventaire' => 'materiel']);
    Route::resource('logistique/commandes', App\Http\Controllers\BackOffice\CommandeController::class);

    // Gestion du profil (généré par Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/tokens', [ProfileController::class, 'generateToken'])->name('profile.tokens.generate');
    Route::delete('/profile/tokens', [ProfileController::class, 'revokeTokens'])->name('profile.tokens.revoke');
});

require __DIR__.'/auth.php';
