<?php

namespace App\DTO;

/**
 * Objet de transport des données d'un livre (DTO).
 * Il transporte les données déjà validées du contrôleur vers le service,
 * sans dépendre de la requête HTTP.
 * Une propriété à null signifie « champ non transmis » (utile pour PATCH).
 */
final class LivreData
{
    public function __construct(
        public readonly ?string $titre = null,
        public readonly ?string $auteur = null,
        public readonly ?float $prix = null,
        public readonly ?int $quantite = null,
    ) {}

    /**
     * Construit le DTO à partir des données validées.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            titre: $data['titre'] ?? null,
            auteur: $data['auteur'] ?? null,
            prix: array_key_exists('prix', $data) ? (float) $data['prix'] : null,
            quantite: array_key_exists('quantite', $data) ? (int) $data['quantite'] : null,
        );
    }

    /**
     * Retourne uniquement les champs transmis.
     * La valeur 0 est conservée (0 !== null).
     */
    public function toArray(): array
    {
        return array_filter(
            get_object_vars($this),
            fn ($valeur) => $valeur !== null,
        );
    }
}
