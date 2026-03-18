<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voiture extends Model
{
    use HasFactory;
    protected $fillable = [
        'modele',
        'nb_places',
    ];

    // Fichier : app/Models/Voiture.php

public function employe()
{
    // La clé étrangère est 'employe_id' 
    return $this->belongsTo(Employe::class, 'employe_id');
}

public function trajets()
{
    // La clé étrangère dans la table trajets est 'voiture_id'
    return $this->hasMany(Trajet::class, 'voiture_id');
}
}
