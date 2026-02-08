<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlatWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ================= AUTH =================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ================= CRUD ALAT (WEB) =================
    Route::get('/alat', [AlatWebController::class, 'index']);
    Route::get('/alat/create', [AlatWebController::class, 'create']);
    Route::post('/alat', [AlatWebController::class, 'store']);
    Route::get('/alat/{id}/edit', [AlatWebController::class, 'edit']);
    Route::put('/alat/{id}', [AlatWebController::class, 'update']);
    Route::delete('/alat/{id}', [AlatWebController::class, 'destroy']);

});

require __DIR__.'/auth.php';
