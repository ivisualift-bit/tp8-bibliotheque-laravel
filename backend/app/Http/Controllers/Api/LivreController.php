<?php

namespace App\Http\Controllers\Api;

use App\DTO\LivreData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLivreRequest;
use App\Http\Requests\UpdateLivreRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use App\Services\LivreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Contrôleur de l'API des livres.
 * Rôle : recevoir la requête HTTP, déléguer au service, renvoyer la réponse.
 */
class LivreController extends Controller
{
    public function __construct(private readonly LivreService $service) {}

    /**
     * GET /api/livres : consulter tout le catalogue (200).
     */
    public function index(): AnonymousResourceCollection
    {
        return LivreResource::collection($this->service->lister());
    }

    /**
     * POST /api/livres : ajouter un livre (201, ou 422 si invalide).
     */
    public function store(StoreLivreRequest $request): JsonResponse
    {
        $livre = $this->service->creer(LivreData::fromArray($request->validated()));

        return (new LivreResource($livre))
            ->additional(['message' => 'Livre ajouté avec succès.'])
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('livres.show', $livre));
    }

    /**
     * GET /api/livres/{id} : consulter un livre (200, ou 404 s'il n'existe pas).
     * Le livre est chargé par la liaison de modèle de route (route model binding).
     */
    public function show(Livre $livre): LivreResource
    {
        return new LivreResource($livre);
    }

    /**
     * PUT   /api/livres/{id} : modification complète (tous les champs requis).
     * PATCH /api/livres/{id} : modification partielle (champs transmis seulement).
     * Réponses : 200, 404 si le livre n'existe pas, 422 si les données sont invalides.
     */
    public function update(UpdateLivreRequest $request, Livre $livre): LivreResource
    {
        $livre = $this->service->modifier($livre, LivreData::fromArray($request->validated()));

        $message = $request->isMethod('PATCH')
            ? 'Livre modifié partiellement avec succès.'
            : 'Livre modifié avec succès.';

        return (new LivreResource($livre))->additional(['message' => $message]);
    }

    /**
     * DELETE /api/livres/{id} : supprimer un livre (200, ou 404 s'il n'existe pas).
     */
    public function destroy(Livre $livre): JsonResponse
    {
        $this->service->supprimer($livre);

        return response()->json(['message' => 'Livre supprimé avec succès.'], 200);
    }
}
