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
        Schema::create('habitacion_reservas', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('reserva');
            $table->foreign('reserva')->references('id')->on('reserva_hotels')->onDelete('cascade');
            $table->unsignedInteger('tipo_habitacion');
            $table->foreign('tipo_habitacion')->references('id')->on('tipo_habitacion_hotels');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('habitacion_reservas');
    }
};
