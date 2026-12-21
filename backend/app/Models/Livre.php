<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    /**
     * Table associée au modèle.
     */
    protected $table = 'livres';

    /**
     * Champs modifiables par affectation de masse (create / update).
     */
    protected $fillable = [
        'titre',
        'auteur',
        'prix',
        'quantite',
    ];

    /**
     * Conversion des types à la lecture.
     */
    protected function casts(): array
    {
        return [
            'prix' => 'decimal:2',
            'quantite' => 'integer',
        ];
    }
}
