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

    // Compter les voitures d’un employé.
    public function voitureCount(int $id){
        return $this->voiture()->where('id_employe', $id)->count();
    }

    //Vérifier si l’employé possède des véhicules appartenant à un modèle particulier
    public function hasVehicleOfType(int $id, string $type){
        return $this->voiture()->where('id_employe', $id)->where('type', $type)->exists();
    }

    // Retourner un statut à l’employé selon le nombre de véhicules qu’il possède :
    // - Si aucun véhicule → statut : « Pas conduteur»
    // - Si au moins 1 véhicule → statut : «Conducteur»
    // - Si plusieurs véhicules → statut : «Conducteur très actif»
    public function getStatus(int $id){
        $count = $this->voitureCount($id);
        if ($count == 0) {
            return "Pas conducteur";
        } elseif ($count == 1) {
            return "Conducteur";
        } else {
            return "Conducteur très actif";
        }
    }

}
