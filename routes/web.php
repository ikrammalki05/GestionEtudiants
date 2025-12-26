<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FirebaseAuthController;
use Illuminate\Support\Facades\Route;

// 1. Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// 2. Authentification Firebase (Route publique pour recevoir le login Google)
Route::post('/login/firebase', [FirebaseAuthController::class, 'loginWithFirebase'])->name('firebase.login');

// 3. Routes protégées (Accessibles uniquement si connecté)
Route::middleware(['auth'])->group(function () {
    
    // Gère toutes les actions : index, create, store, show, edit, update, destroy
    Route::resource('students', StudentController::class);
    
    // Routes de profil (si vous utilisez Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. Authentification standard Laravel
require __DIR__.'/auth.php';