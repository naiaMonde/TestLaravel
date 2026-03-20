<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Voiture as VoitureModel;

class VoitureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        VoitureModel::factory()->count(10)->create();
    }
}
