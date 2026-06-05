<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Illuminate\Http\Request $request) {
    $user = $request->user();
    
    return view('dashboard', [
        'total' => $user->applications()->count(),
        'pending' => $user->applications()->where('status', 'en attente')->count(),
        'interview' => $user->applications()->where('status', 'entretien')->count(),
        'accepted' => $user->applications()->where('status', 'acceptée')->count(),
        'rejected' => $user->applications()->where('status', 'refusée')->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\InterviewController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ──────────────────────────────────────────────
    // APPLICATIONS ROUTES
    // ──────────────────────────────────────────────
    
    // 1. Custom routes for Soft Deletes MUST be placed BEFORE the resource route.
    // Otherwise, Laravel might confuse '{application}' with 'archived' in the URL.
    Route::get('/applications/archived', [ApplicationController::class, 'archived'])->name('applications.archived');
    Route::patch('/applications/{id}/restore', [ApplicationController::class, 'restore'])->name('applications.restore');
    
    // 2. Resource route for standard CRUD operations.
    // This automatically creates 7 routes: index, create, store, show, edit, update, destroy.
    // All routes are named automatically (e.g., 'applications.index').
    Route::resource('applications', ApplicationController::class);

    // ──────────────────────────────────────────────
    // INTERVIEWS ROUTES (Nested Resource)
    // ──────────────────────────────────────────────
    
    // This automatically creates routes like /applications/{application}/interviews
    Route::resource('applications.interviews', InterviewController::class);
});

require __DIR__.'/auth.php';
