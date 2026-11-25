<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservaHotel extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'reserva_hotels';
    public function habitaciones(){
        return $this->hasMany('App\Models\HabitacionReserva', 'reserva', 'id')
        ->join('tipo_habitacion_hotels', 'tipo_habitacion_hotels.id', '=','habitacion_reservas.tipo_habitacion')
        ->select('habitacion_reservas.*','tipo_habitacion_hotels.nombre as tipo_habitacion');
    }

    public function huespedes(){
        return $this->hasMany('App\Models\HuespedReserva', 'reserva', 'id');
    }
}
