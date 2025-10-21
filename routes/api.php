<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;

Route::get('/genres', [GenreController::class, 'index']);   // Read all
Route::get('/genres/{id}', [GenreController::class, 'show']); // Show

Route::get('/authors', [AuthorController::class, 'index']);   // Read all
Route::get('/authors/{id}', [AuthorController::class, 'show']); // Show

Route::middleware(['auth:api', 'isAdmin'])->group(function () {
    Route::post('/genres', [GenreController::class, 'store']);   // Create
    Route::put('/genres/{id}', [GenreController::class, 'update']); // Update
    Route::delete('/genres/{id}', [GenreController::class, 'destroy']); // Delete

    Route::post('/authors', [AuthorController::class, 'store']);
    Route::put('/authors/{id}', [AuthorController::class, 'update']);
    Route::delete('/authors/{id}', [AuthorController::class, 'destroy']);
});
