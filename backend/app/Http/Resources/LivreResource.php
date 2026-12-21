<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Représentation JSON d'un livre renvoyée au client.
 * Seules les informations utiles sont exposées (pas de timestamps).
 */
class LivreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'auteur' => $this->auteur,
            'prix' => (float) $this->prix,
            'quantite' => (int) $this->quantite,
        ];
    }
}
