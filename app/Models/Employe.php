<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'prenom',
        'email',
    ];

    public function campus()
    {
        return $this->belongsToMany(Campus::class, 'frequentes', 'id_emp', 'id_campus');
    }

    public function voiture()
    {
        // 'id_emp' = nom réel de la colonne dans la table voitures
        return $this->hasMany(Voiture::class, 'id_emp');
    }

    public function voitureCount(int $id)
    {
        return $this->voiture()->count();
    }

    public function hasVehicleOfType(int $id, string $type)
    {
        return $this->voiture()->where('type', $type)->exists();
    }

    public function getStatus(int $id)
    {
        $count = $this->voitureCount($id);
        if ($count == 0)      return "Pas conducteur";
        elseif ($count == 1)  return "Conducteur";
        else                  return "Conducteur très actif";
    }
};
