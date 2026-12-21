<?php

namespace App\Http\Requests;

use Illuminate\Validation\Validator;

/**
 * Validation de la modification d'un livre.
 *  - PUT   /api/livres/{id} : modification complète, tous les champs sont obligatoires.
 *  - PATCH /api/livres/{id} : modification partielle, seuls les champs transmis sont validés
 *    (avec les mêmes contraintes que la création). La valeur 0 est acceptée.
 */
class UpdateLivreRequest extends StoreLivreRequest
{
    private const CHAMPS = ['titre', 'auteur', 'prix', 'quantite'];

    public function rules(): array
    {
        $regles = parent::rules();

        if ($this->isMethod('PATCH')) {
            // « sometimes » : la règle ne s'applique que si le champ est présent.
            foreach ($regles as $champ => $liste) {
                $regles[$champ] = array_merge(['sometimes'], $liste);
            }
        }

        return $regles;
    }

    /**
     * Une modification partielle doit contenir au moins un champ modifiable.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $transmis = array_intersect(array_keys($this->all()), self::CHAMPS);

                if ($this->isMethod('PATCH') && $transmis === []) {
                    $validator->errors()->add(
                        'livre',
                        'Fournir au moins un champ à modifier : titre, auteur, prix ou quantite.'
                    );
                }
            },
        ];
    }
}
