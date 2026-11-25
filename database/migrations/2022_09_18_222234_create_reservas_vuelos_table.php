<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reservas_vuelos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('tipo_vuelo');
            $table->date('fecha_salida');
            $table->time('hora_salida');
            $table->date('fecha_regreso');
            $table->time('hora_regreso');
            $table->string('ciudad_salida');
            $table->string('ciudad_destino');
            $table->string('clase_vuelo');
            $table->integer('total_adultos');
            $table->integer('total_niños');
            $table->unsignedInteger('vuelo');
            $table->foreign('vuelo')->references('id')->on('vuelos_aerolineas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reservas_vuelos');
    }
};
