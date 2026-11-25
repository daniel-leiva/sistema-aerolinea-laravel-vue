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
        Schema::create('transaccion_vuelos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titulo_usuario');
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('email');
            $table->integer('telefono');
            $table->string('metodo_pago');
            $table->string('nombre_tarjeta')->default('none');
            $table->bigInteger('numero_tarjeta')->default(0);
            $table->integer('ccv_tarjeta')->default(0);
            $table->unsignedInteger('reserva');
            $table->foreign('reserva')->references('id')->on('reservas_vuelos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transaccion_vuelos');
    }
};
