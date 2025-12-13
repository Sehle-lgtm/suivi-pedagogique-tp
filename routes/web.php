<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\EtudiantController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route de test
Route::get('/test', function() {
    return '✅ TP Sprint 2 - Gestion des Enseignants et Étudiants';
});

// ============================================
// ROUTES POUR LES ENSEIGNANTS (COMPLET)
// ============================================

// Routes CRUD complètes pour les enseignants
Route::resource('enseignants', EnseignantController::class);

// Routes supplémentaires pour les enseignants
Route::get('/enseignants/{id}/etudiants', [EnseignantController::class, 'etudiants'])
    ->name('enseignants.etudiants');

// Export des enseignants
Route::get('/enseignants/export/pdf', [EnseignantController::class, 'exportPDF'])
    ->name('enseignants.export.pdf');

Route::get('/enseignants/export/excel', [EnseignantController::class, 'exportExcel'])
    ->name('enseignants.export.excel');

// Recherche d'enseignants
Route::get('/enseignants/search', [EnseignantController::class, 'search'])
    ->name('enseignants.search');

// Statistiques enseignants
Route::get('/enseignants/statistiques', [EnseignantController::class, 'statistiques'])
    ->name('enseignants.statistiques');

// Enseignants sans étudiants
Route::get('/enseignants-sans-etudiants', [EnseignantController::class, 'sansEtudiants'])
    ->name('enseignants.sans-etudiants');

// Assigner/retirer étudiant à un enseignant
Route::post('/enseignants/{enseignantId}/assigner-etudiant/{etudiantId}',
    [EnseignantController::class, 'assignerEtudiant'])
    ->name('enseignants.assigner-etudiant');

Route::delete('/enseignants/{enseignantId}/retirer-etudiant/{etudiantId}',
    [EnseignantController::class, 'retirerEtudiant'])
    ->name('enseignants.retirer-etudiant');

// ============================================
// ROUTES POUR LES ÉTUDIANTS (COMPLET)
// ============================================

// Routes CRUD complètes pour les étudiants
Route::resource('etudiants', EtudiantController::class);

// Routes supplémentaires pour les étudiants
Route::get('/etudiants/{id}/enseignant', [EtudiantController::class, 'enseignant'])
    ->name('etudiants.enseignant');

// Étudiants sans enseignant
Route::get('/etudiants-sans-enseignant', [EtudiantController::class, 'sansEnseignant'])
    ->name('etudiants.sans-enseignant');

// Export des étudiants
Route::get('/etudiants/export/pdf', [EtudiantController::class, 'exportPDF'])
    ->name('etudiants.export.pdf');

Route::get('/etudiants/export/excel', [EtudiantController::class, 'exportExcel'])
    ->name('etudiants.export.excel');

// Recherche d'étudiants
Route::get('/etudiants/search', [EtudiantController::class, 'search'])
    ->name('etudiants.search');

// Statistiques étudiants
Route::get('/etudiants/statistiques', [EtudiantController::class, 'statistiques'])
    ->name('etudiants.statistiques');

// Assignation manuelle d'enseignant
Route::post('/etudiants/{etudiantId}/assigner-enseignant/{enseignantId}',
    [EtudiantController::class, 'assignerEnseignant'])
    ->name('etudiants.assigner-enseignant');

// ============================================
// ROUTES COMMUNES
// ============================================

// Tableau de bord
Route::get('/dashboard', function() {
    return view('dashboard');
})->name('dashboard');

// Accueil - Redirection vers enseignants
Route::get('/', function() {
    return redirect()->route('enseignants.index');
})->name('home');

// À propos
Route::get('/about', function() {
    return view('about', [
        'title' => 'À propos',
        'description' => 'Système de gestion des enseignants et étudiants'
    ]);
})->name('about');

// Contact
Route::get('/contact', function() {
    return view('contact');
})->name('contact');

// ============================================
// ROUTES API POUR APPLICATIONS EXTERNES
// ============================================

Route::prefix('api')->group(function() {
    // API Enseignants
    Route::get('/enseignants', [EnseignantController::class, 'apiIndex']);
    Route::get('/enseignants/{id}', [EnseignantController::class, 'apiShow']);
    Route::post('/enseignants', [EnseignantController::class, 'apiStore']);
    Route::put('/enseignants/{id}', [EnseignantController::class, 'apiUpdate']);
    Route::delete('/enseignants/{id}', [EnseignantController::class, 'apiDestroy']);

    // API Étudiants
    Route::get('/etudiants', [EtudiantController::class, 'apiIndex']);
    Route::get('/etudiants/{id}', [EtudiantController::class, 'apiShow']);
    Route::post('/etudiants', [EtudiantController::class, 'apiStore']);
    Route::put('/etudiants/{id}', [EtudiantController::class, 'apiUpdate']);
    Route::delete('/etudiants/{id}', [EtudiantController::class, 'apiDestroy']);

    // API Statistiques
    Route::get('/stats/enseignants', [EnseignantController::class, 'apiStats']);
    Route::get('/stats/etudiants', [EtudiantController::class, 'apiStats']);
});

// ============================================
// ROUTES POUR LES RAPPORTS
// ============================================

Route::prefix('rapports')->group(function() {
    // Rapport enseignants par spécialité
    Route::get('/enseignants-par-specialite', [EnseignantController::class, 'rapportParSpecialite'])
        ->name('rapports.enseignants-par-specialite');

    // Rapport étudiants par filière
    Route::get('/etudiants-par-filiere', [EtudiantController::class, 'rapportParFiliere'])
        ->name('rapports.etudiants-par-filiere');

    // Rapport enseignants-étudiants
    Route::get('/enseignants-etudiants', function() {
        return view('rapports.enseignants-etudiants');
    })->name('rapports.enseignants-etudiants');
});

// ============================================
// ROUTES DE FALLBACK (404)
// ============================================

Route::fallback(function() {
    return response()->view('errors.404', [], 404);
});
