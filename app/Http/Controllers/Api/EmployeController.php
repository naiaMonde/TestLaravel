<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employe;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Info(
 *     title="API Covoiturage",
 *     version="1.0.0",
 *     description="Gestion des employés, voitures et trajets de covoiturage"
 * )
 * @OA\Server(url="/api")
 */
class EmployeController extends Controller
{
    /**
     * Retourne tous les employés en base.
     *
     * @OA\Get(
     *     path="/employes",
     *     summary="Liste tous les employés",
     *     tags={"Employés"},
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Employe"))
     *     )
     * )
     */
    public function index(): JsonResponse
    {
        return response()->json(Employe::all());
    }

    /**
     * Crée un nouvel employé après validation des champs obligatoires.
     * L'email doit être unique en base.
     *
     * @OA\Post(
     *     path="/employes",
     *     summary="Créer un employé",
     *     tags={"Employés"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/EmployeRequest")
     *     ),
     *     @OA\Response(response=201, description="Employé créé avec succès",
     *         @OA\JsonContent(ref="#/components/schemas/Employe")),
     *     @OA\Response(response=422, description="Champs manquants ou email déjà utilisé")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom'    => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email'  => 'required|email|unique:employes,email',
        ]);

        $employe = Employe::create($validated);
        return response()->json($employe, 201);
    }

    /**
     * Cherche un employé par son ID — renvoie 404 s'il n'existe pas.
     *
     * @OA\Get(
     *     path="/employes/{id}",
     *     summary="Afficher un employé",
     *     tags={"Employés"},
     *     @OA\Parameter(name="id", in="path", required=true,
     *         @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Employé trouvé",
     *         @OA\JsonContent(ref="#/components/schemas/Employe")),
     *     @OA\Response(response=404, description="Cet employé n'existe pas")
     * )
     */
    public function show(int $id): JsonResponse
    {
        return response()->json(Employe::findOrFail($id));
    }

    /**
     * Met à jour les infos d'un employé existant.
     * On vérifie que l'email reste unique, en excluant l'employé lui-même.
     *
     * @OA\Put(
     *     path="/employes/{id}",
     *     summary="Modifier un employé",
     *     tags={"Employés"},
     *     @OA\Parameter(name="id", in="path", required=true,
     *         @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(ref="#/components/schemas/EmployeRequest")),
     *     @OA\Response(response=200, description="Employé mis à jour",
     *         @OA\JsonContent(ref="#/components/schemas/Employe")),
     *     @OA\Response(response=404, description="Cet employé n'existe pas")
     * )
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $employe = Employe::findOrFail($id);

        $validated = $request->validate([
            'nom'    => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email'  => 'required|email|unique:employes,email,' . $id,
        ]);

        $employe->update($validated);
        return response()->json($employe);
    }

    /**
     * Supprime définitivement un employé.
     * Les voitures liées seront aussi supprimées (cascade en base).
     *
     * @OA\Delete(
     *     path="/employes/{id}",
     *     summary="Supprimer un employé",
     *     tags={"Employés"},
     *     @OA\Parameter(name="id", in="path", required=true,
     *         @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Supprimé, rien à retourner"),
     *     @OA\Response(response=404, description="Cet employé n'existe pas")
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        Employe::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}