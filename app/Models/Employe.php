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
        return $this->hasMany(Campus::class, 'id_campus');
    }

    public function voiture()
    {
        return $this->hasMany(Voiture::class, 'id_voiture');
    }
}
