<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResourceController;

// Routes publiques
Route::get('/workshops', [WorkshopController::class, 'index']);
Route::get('/resources', [ResourceController::class, 'index']);

// Authentification
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/workshops/{id}/register', [RegistrationController::class, 'store']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Routes admin
    Route::get('/admin/workshops', [WorkshopController::class, 'adminIndex'])
        ->middleware('role:admin');
        

});