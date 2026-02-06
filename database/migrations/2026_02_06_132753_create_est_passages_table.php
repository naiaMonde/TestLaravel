<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstPassagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('est_passages', function (Blueprint $table) {
            $table->foreignId('id_trajet')->constrained('trajets')->onDelete('cascade');
            $table->foreignId('id_emp')->constrained('employes')->onDelete('cascade');
            $table->timestamps();
            $table->primary(['id_trajet', 'id_emp']);
            $table->date('date_inscription');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('est_passages');
    }
}
