<?php

use App\Http\Controllers\Api\LivreController;
use Illuminate\Support\Facades\Route;

// Préfixe automatique : /api
Route::apiResource('livres', LivreController::class)
    ->only(['index', 'store', 'show']);
