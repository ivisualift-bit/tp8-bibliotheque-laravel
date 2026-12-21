<?php

use App\Http\Controllers\Api\LivreController;
use Illuminate\Support\Facades\Route;

// Préfixe automatique : /api
// GET    /api/livres          -> index    (catalogue)
// POST   /api/livres          -> store    (ajout)
// GET    /api/livres/{livre}  -> show     (un livre)
// PUT    /api/livres/{livre}  -> update   (modification complète)
// PATCH  /api/livres/{livre}  -> update   (modification partielle)
// DELETE /api/livres/{livre}  -> destroy  (suppression)
Route::apiResource('livres', LivreController::class);
