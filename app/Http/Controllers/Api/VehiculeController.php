<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voiture;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VehiculeController extends Controller
{
    /**
     * Retourne toutes les voitures avec l'employé propriétaire inclus.
     *
     * @OA\Get(
     *     path="/voitures",
     *     summary="Liste toutes les voitures",
     *     tags={"Voitures"},
     *     @OA\Response(response=200, description="OK",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Voiture")))
     * )
     */
    public function index(): JsonResponse
    {
        return response()->json(Voiture::with('employe')->get());
    }

    /**
     * Enregistre une nouvelle voiture rattachée à un employé existant.
     *
     * @OA\Post(
     *     path="/voitures",
     *     summary="Créer une voiture",
     *     tags={"Voitures"},
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(ref="#/components/schemas/VoitureRequest")),
     *     @OA\Response(response=201, description="Voiture créée",
     *         @OA\JsonContent(ref="#/components/schemas/Voiture")),
     *     @OA\Response(response=422, description="Données invalides ou employé introuvable")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'modele'    => 'required|string|max:255',
            'nb_places' => 'required|integer|min:1|max:9',
            'id_emp'    => 'required|integer|exists:employes,id',
        ]);

        $voiture = Voiture::create($validated);
        return response()->json($voiture, 201);
    }

    /**
     * Affiche une voiture avec les détails de son propriétaire.
     *
     * @OA\Get(
     *     path="/voitures/{id}",
     *     summary="Afficher une voiture",
     *     tags={"Voitures"},
     *     @OA\Parameter(name="id", in="path", required=true,
     *         @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Voiture trouvée",
     *         @OA\JsonContent(ref="#/components/schemas/Voiture")),
     *     @OA\Response(response=404, description="Cette voiture n'existe pas")
     * )
     */
    public function show(int $id): JsonResponse
    {
        return response()->json(Voiture::with('employe')->findOrFail($id));
    }

    /**
     * Modifie les infos d'une voiture — on peut aussi changer le propriétaire.
     *
     * @OA\Put(
     *     path="/voitures/{id}",
     *     summary="Modifier une voiture",
     *     tags={"Voitures"},
     *     @OA\Parameter(name="id", in="path", required=true,
     *         @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(ref="#/components/schemas/VoitureRequest")),
     *     @OA\Response(response=200, description="Voiture mise à jour",
     *         @OA\JsonContent(ref="#/components/schemas/Voiture")),
     *     @OA\Response(response=404, description="Cette voiture n'existe pas")
     * )
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $voiture = Voiture::findOrFail($id);

        $validated = $request->validate([
            'modele'    => 'required|string|max:255',
            'nb_places' => 'required|integer|min:1|max:9',
            'id_emp'    => 'required|integer|exists:employes,id',
        ]);

        $voiture->update($validated);
        return response()->json($voiture);
    }

    /**
     * Supprime une voiture. Les trajets associés seront aussi supprimés en cascade.
     *
     * @OA\Delete(
     *     path="/voitures/{id}",
     *     summary="Supprimer une voiture",
     *     tags={"Voitures"},
     *     @OA\Parameter(name="id", in="path", required=true,
     *         @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Supprimée, rien à retourner"),
     *     @OA\Response(response=404, description="Cette voiture n'existe pas")
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        Voiture::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}