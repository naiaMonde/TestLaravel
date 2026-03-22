<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Voiture",
 *     @OA\Property(property="id",         type="integer", example=1),
 *     @OA\Property(property="modele",     type="string",  example="Peugeot 308"),
 *     @OA\Property(property="nb_places",  type="integer", example=5),
 *     @OA\Property(property="id_emp",     type="integer", example=1),
 *     @OA\Property(property="created_at", type="string",  example="2026-01-15T10:00:00Z"),
 *     @OA\Property(property="updated_at", type="string",  example="2026-01-15T10:00:00Z")
 * )
 * @OA\Schema(
 *     schema="VoitureRequest",
 *     required={"modele","nb_places","id_emp"},
 *     @OA\Property(property="modele",    type="string",  example="Peugeot 308"),
 *     @OA\Property(property="nb_places", type="integer", example=5),
 *     @OA\Property(property="id_emp",    type="integer", example=1)
 * )
 */
class Voiture extends Model
{
    use HasFactory;

    protected $fillable = ['modele', 'nb_places', 'id_emp'];

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'id_emp');
    }

    public function trajets()
    {
        return $this->hasMany(Trajet::class, 'id_voiture');
    }
}