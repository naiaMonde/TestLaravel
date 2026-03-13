<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employe as EmployeModel;

class Employe extends Seeder
{
    public function run(): void
    {
        EmployeModel::factory()->count(10)->create();
    }
}