<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employe;
use App\Models\Campus;

class FrequenteSeeder extends Seeder
{
    public function run(): void
    {
        $employes = Employe::all();
        $campus   = Campus::all();

        foreach ($employes as $employe) {
            // Chaque employé est associé à au moins 1 campus aléatoire
            $employe->campus()->attach(
                $campus->random(1)->pluck('id')->toArray()
            );
        }
    }
}