<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatController;

Route::apiResource('alat', AlatController::class);

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/alat', [AlatController::class, 'index']);
Route::post('/alat', [AlatController::class, 'store']);
Route::put('/alat/{id}', [AlatController::class, 'update']);
Route::delete('/alat/{id}', [AlatController::class, 'destroy']);
