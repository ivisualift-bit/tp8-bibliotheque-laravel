<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Validation des données envoyées pour ajouter un livre (POST /api/livres).
 * Les mêmes règles sont réutilisées pour la modification (UpdateLivreRequest).
 */
class StoreLivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // pas d'authentification dans ce TP
    }

    /**
     * Règles communes : tous les champs sont obligatoires.
     */
    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'auteur' => ['required', 'string', 'max:150'],
            'prix' => ['bail', 'required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'quantite' => ['bail', 'required', 'integer', 'min:0', 'max:4294967295'],
        ];
    }

    /**
     * Messages d'erreur en français.
     */
    public function messages(): array
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'titre.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'auteur.max' => 'L\'auteur ne doit pas dépasser 150 caractères.',
            'prix.numeric' => 'Le prix doit être un nombre.',
            'prix.decimal' => 'Le prix doit avoir au plus 2 décimales.',
            'prix.min' => 'Le prix doit être positif ou nul.',
            'prix.max' => 'Le prix ne doit pas dépasser 99999999.99.',
            'quantite.integer' => 'La quantité doit être un nombre entier.',
            'quantite.min' => 'La quantité doit être positive ou nulle.',
            'quantite.max' => 'La quantité est trop grande.',
        ];
    }

    public function attributes(): array
    {
        return [
            'titre' => 'titre',
            'auteur' => 'auteur',
            'prix' => 'prix',
            'quantite' => 'quantité',
        ];
    }

    /**
     * Réponse 422 homogène en cas de données invalides.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Les données envoyées sont invalides.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
