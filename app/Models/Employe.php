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
    // Utilise la table pivot 'campus_employe' définie dans ton TD1 
    return $this->belongsToMany(Campus::class, 'campus_employe');
}

public function voitures() // Au pluriel car hasMany 
{
    // La clé étrangère dans la table voitures est 'employe_id'
    return $this->hasMany(Voiture::class, 'id_emp');
}

public function countVoitures() {
    return $this->voitures()->count();
}

public function checkModele($modele) {
    return $this->voitures()->where('modele', $modele)->exists();
}

public function getStatut() {
    $count = $this->countVoitures();
    if ($count == 0) return "Pas conducteur";
    return $count > 1 ? "Conducteur très actif" : "Conducteur";
}

}
