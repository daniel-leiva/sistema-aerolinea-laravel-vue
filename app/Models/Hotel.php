<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;
    public $timestamps = False;

    public function tipo_habitaciones()
    {
        return $this->hasMany('App\Models\TipoHabitacionHotel', 'hotel', 'id');
    }

    public function imagenes()
    {
        return $this->hasMany('App\Models\ImagenHotel', 'hotel', 'id');
    }
}
