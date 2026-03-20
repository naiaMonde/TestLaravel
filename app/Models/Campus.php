<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    use HasFactory;
protected $table = 'campus'; // force le nom de la table

    protected $fillable = [
        'description',
        'email',
        'type',
    ];

    public function employe()
    {
        return $this->hasMany(Employe::class, 'id_campus');
    }

    public function trajetsDepart()
    {
        return $this->hasMany(Trajet::class, 'id_campus_depart');
    }

    public function trajetsArrivee()
    {
        return $this->hasMany(Trajet::class, 'id_campus_arrivee');
    }
}
