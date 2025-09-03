<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;

// ===== Rutas públicas de autenticación =====
Route::post('register', [AuthController::class, 'register']);
Route::post('login',    [AuthController::class, 'login']);

// ===== Rutas públicas de lectura =====
Route::get('articles',            [ArticleController::class, 'index'])->name('api.articles.index');
Route::get('articles/{article}',  [ArticleController::class, 'show'])->name('api.articles.show');

// ===== Rutas protegidas por Sanctum =====
Route::middleware('auth:sanctum')->group(function () {
    // Perfil y sesión
    Route::get('me',               [AuthController::class, 'me']);
    Route::post('logout',          [AuthController::class, 'logout']);
    Route::post('logout-all',      [AuthController::class, 'logoutAll']); // opcional: cerrar todos los tokens

    // Escritura de artículos
    Route::post('articles',                 [ArticleController::class, 'store'])->name('api.articles.store');
    Route::put('articles/{article}',        [ArticleController::class, 'update'])->name('api.articles.update');
    Route::post('articles/{article}',       [ArticleController::class, 'update'])->name('api.articles.update.post'); // soporte POST + _method=PUT
    Route::delete('articles/{article}',     [ArticleController::class, 'destroy'])->name('api.articles.destroy');
});
