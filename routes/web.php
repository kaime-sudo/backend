<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

// Route de debug temporaire
Route::get('/debug', function () {
    $users = User::all();
    return response()->json($users->toArray());
});