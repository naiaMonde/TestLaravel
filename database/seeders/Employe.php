<?php
// database/seeders/Employe.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employe as EmployeModel;
use App\Models\Voiture;

class Employe extends Seeder
{
    public function run(): void
    {
        EmployeModel::factory()->count(10)->create()->each(function ($employe) {
            $nbVoitures = rand(0, 2); // 0, 1 ou 2 voitures

            Voiture::factory()->count($nbVoitures)->create([
                'id_emp' => $employe->id,
            ]);
        });
    }
}
