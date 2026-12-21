<?php

namespace App\Services;

use App\DTO\LivreData;
use App\Models\Livre;
use Illuminate\Database\Eloquent\Collection;

/**
 * Logique métier et accès aux données des livres (via Eloquent).
 * Le contrôleur ne manipule jamais directement la base.
 */
class LivreService
{
    /**
     * Liste de tous les livres, triés par identifiant.
     */
    public function lister(): Collection
    {
        return Livre::query()->orderBy('id')->get();
    }

    /**
     * Ajoute un livre au catalogue.
     */
    public function creer(LivreData $donnees): Livre
    {
        return Livre::create($donnees->toArray());
    }

    /**
     * Modifie un livre : seuls les champs présents dans le DTO sont mis à jour.
     * PUT  : le DTO contient tous les champs.
     * PATCH: le DTO ne contient que les champs transmis, les autres restent inchangés.
     */
    public function modifier(Livre $livre, LivreData $donnees): Livre
    {
        $livre->update($donnees->toArray());

        return $livre;
    }

    /**
     * Supprime un livre du catalogue.
     */
    public function supprimer(Livre $livre): void
    {
        $livre->delete();
    }
}
