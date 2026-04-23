<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Portfolio Gracien Mwilambwe
|--------------------------------------------------------------------------
*/

// --- PARTIE PUBLIQUE (FRONT-END) ---

// Affiche le portfolio avec les projets venant de la base de données
Route::get('/', [ProjectController::class, 'index'])->name('home');

// Enregistre les messages envoyés via le formulaire de contact
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');


// --- PARTIE ADMINISTRATION (BACK-END) ---

// 1. GESTION DES MESSAGES
// Affiche la liste des messages reçus
Route::get('/admin/messages', [ContactController::class, 'index'])->name('admin.messages');

// Supprime un message spécifique
Route::delete('/admin/messages/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');


// 2. GESTION DES PROJETS (CRUD COMPLET)
// --- GESTION DES PROJETS (CRUD COMPLET) ---

// Affiche la page admin des projets
Route::get('/admin/projets', [ProjectController::class, 'adminIndex'])->name('admin.projects.index');

// Route pour l'AJOUT (POST)
Route::post('/admin/projets', [ProjectController::class, 'store'])->name('admin.projects.store');

// Route pour la MODIFICATION (PUT) - C'est celle-ci qui manquait !
Route::put('/admin/projets/{id}', [ProjectController::class, 'update'])->name('admin.projects.update');

// Route pour la SUPPRESSION (DELETE)
Route::delete('/admin/projets/{id}', [ProjectController::class, 'destroy'])->name('admin.projects.destroy');
