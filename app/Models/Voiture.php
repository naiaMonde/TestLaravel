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

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'id_emp'); // déjà bon dans ton fichier
    }

    public function trajets()
    {
        return $this->hasMany(Trajet::class, 'id_voiture');
    }
}
