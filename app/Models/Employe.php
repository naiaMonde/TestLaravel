<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Employe",
 *     @OA\Property(property="id",         type="integer", example=1),
 *     @OA\Property(property="nom",        type="string",  example="Dupont"),
 *     @OA\Property(property="prenom",     type="string",  example="Jean"),
 *     @OA\Property(property="email",      type="string",  example="jean.dupont@gmail.com"),
 *     @OA\Property(property="created_at", type="string",  example="2026-01-15T10:00:00Z"),
 *     @OA\Property(property="updated_at", type="string",  example="2026-01-15T10:00:00Z")
 * )
 * @OA\Schema(
 *     schema="EmployeRequest",
 *     required={"nom","prenom","email"},
 *     @OA\Property(property="nom",    type="string", example="Dupont"),
 *     @OA\Property(property="prenom", type="string", example="Jean"),
 *     @OA\Property(property="email",  type="string", format="email", example="jean.dupont@gmail.com")
 * )
 */
class Employe extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'prenom', 'email'];

    public function campus()
    {
        return $this->hasMany(Campus::class, 'id_campus');
    }

    public function voiture()
    {
        return $this->hasMany(Voiture::class, 'id_emp');
    }

    public function voitureCount(int $id)
    {
        return $this->voiture()->where('id_emp', $id)->count();
    }

    public function hasVehicleOfType(int $id, string $type)
    {
        return $this->voiture()->where('id_emp', $id)->where('type', $type)->exists();
    }

    public function getStatus(int $id)
    {
        $count = $this->voitureCount($id);
        if ($count == 0)      return "Pas conducteur";
        elseif ($count == 1)  return "Conducteur";
        else                  return "Conducteur très actif";
    }
}