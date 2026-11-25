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
        Schema::create('vuelos_aerolineas', function (Blueprint $table) {
            $table->increments('id');
            $table->date('fecha_salida');
            $table->date('fecha_regreso');
            $table->time('tiempo_vuelo', $precision = 0);
            $table->time('hora_llegada', $precision = 0);
            $table->string('ciudad_salida');
            $table->string('ciudad_destino');
            $table->unsignedInteger('aerolinea');
            $table->foreign('aerolinea')->references('id')->on('aerolineas')->onDelete('cascade');
            $table->integer('precio');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vuelos_aerolineas');
    }
};
