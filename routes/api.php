<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Api\UserController;
use App\Models\User;

Route::bind('user', function ($value) {
    return is_numeric($value)
        ? User::findOrFail($value) // Si és un número, busca per ID
        : User::where('email', $value)->firstOrFail(); // Si no és un número, busca per email
});

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
// Protegida pel middleware 'auth:sanctum'
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
    Route::apiResource('user', UserController::class)->only(['index', 'show']); //solo index y show por ahora
});

