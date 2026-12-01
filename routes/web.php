
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ConnexionController;

Route::get('/', function () {
    return view('welcome');
})->name('accueil');

// Inscription
Route::get('/inscription', [InscriptionController::class, 'create'])
    ->name('inscription');

Route::post('/inscription', [InscriptionController::class, 'store'])
    ->name('inscription.store');

// Connexion
Route::get('/connexion', [ConnexionController::class, 'create'])
    ->name('connexion');

Route::post('/connexion', [ConnexionController::class, 'store'])
    ->name('connexion.store');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Déconnexion
Route::post('/deconnexion', [ConnexionController::class, 'destroy'])
    ->middleware('auth')
    ->name('deconnexion');
