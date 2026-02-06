<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFrequentesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('frequentes', function (Blueprint $table) {
            $table->foreignId('id_emp')->constrained('employes')->onDelete('cascade');
            $table->foreignId('id_campus')->constrained('campus')->onDelete('cascade');
            $table->primary(['id_emp', 'id_campus']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('frequentes');
    }
}
