<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trajet extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_time_depart',
        'date_time_arrivee',
    ];

    public function voiture()
    {
        return $this->belongsTo(Voiture::class, 'id_voiture');
    }

    public function campusDepart()
    {
        return $this->belongsTo(Campus::class, 'id_campus_depart');
    }

    public function campusArrivee()
    {
        return $this->belongsTo(Campus::class, 'id_campus_arrivee');
    }
}
