<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrajetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trajets', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->date('date_time_depart');
            $table->date('date_time_arrivee');
            $table->foreignId('id_campus_depart')->constrained('campus')->onDelete('cascade');
            $table->foreignId('id_campus_arrivee')->constrained('campus')->onDelete('cascade');
            $table->foreignId('id_voiture')->constrained('voitures')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trajets');
    }
}
