<?php

namespace App\Http\Controllers;

use App\Models\HabitacionReserva;
use App\Models\Hotel;
use App\Models\ImagenHotel;
use App\Models\TipoHabitacionHotel;
use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Driver\Selector;

class HotelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($nombre, $ciudad)
    {
        $hotel = Hotel::where([
            ['nombre', '=', $nombre],
            ['ciudad', '=', $ciudad]
        ])
        ->with('tipo_habitaciones')
        ->with('imagenes')
        ->get();
        return $hotel;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $hotel = new Hotel();
        $hotel->nombre = $request->nombre_hotel;
        $hotel->ciudad = $request->ciudad_hotel;
        $hotel->descripcion = $request->descripcion_hotel;
        $hotel->capacidad = $request->capacidad_hotel;
        $hotel->save();

        if($request->has('tipo_habitaciones')){
            for($i = 0; $i < count($request->tipo_habitaciones); $i++){
                $tipo_habitacion = new TipoHabitacionHotel();
                $tipo_habitacion->nombre = $request->tipo_habitaciones[$i]['nombre'];
                $tipo_habitacion->capacidad = $request->tipo_habitaciones[$i]['capacidad'];
                $tipo_habitacion->precio = $request->tipo_habitaciones[$i]['precio'];
                $tipo_habitacion->hotel = $hotel->id;
                $tipo_habitacion->save();
            }
        }

        if($request->has('imagenes')){
            for($a = 0; $a < count($request->imagenes); $a++){
                $imagen = new ImagenHotel();
                $imagen->nombre = $request->imagenes[$a]['nombre'];
                $imagen->url = $request->imagenes[$a]['url'];
                $imagen->hotel = $hotel->id;
                $imagen->save();
            }
        }

        $resultado = Hotel::where('id', $hotel->id)
        ->with('tipo_habitaciones')
        ->with('imagenes')->get();

        return $resultado;
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function show(Hotel $hotel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function edit(Hotel $hotel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Hotel $hotel)
    {
        $modificar_hotel = Hotel::findOrFail($request->id_hotel);
        if($request->has('nombre_hotel')){
            $modificar_hotel->nombre = $request->nombre_hotel;
        }

        if($request->has('ciudad_hotel')){
            $modificar_hotel->ciudad = $request->ciudad_hotel;
        }

        if($request->has('descripcion_hotel')){
            $modificar_hotel->descripcion = $request->descripcion_hotel;
        }

        if($request->has('capacidad_hotel')){
            $modificar_hotel->capacidad = $request->capacidad_hotel;
        }
        $modificar_hotel->save();

        if($request->has('tipo_habitaciones')){
            for($a = 0; $a < count($request->tipo_habitaciones); $a++){
                $modificar_habitacion = TipoHabitacionHotel::findOrFail($request->tipo_habitaciones[$a]['id']);
                $modificar_habitacion->nombre = $request->tipo_habitaciones[$a]['nombre'];
                $modificar_habitacion->capacidad = $request->tipo_habitaciones[$a]['capacidad'];
                $modificar_habitacion->precio = $request->tipo_habitaciones[$a]['precio'];
                $modificar_habitacion->save();
            }
        }

        if($request->has('imagenes')){
            for($e = 0; $e < count($request->imagenes); $e++){
                $modificar_imagen = ImagenHotel::findOrFail($request->imagenes[$e]['id']);
                $modificar_imagen->nombre = $request->imagenes[$e]['nombre'];
                $modificar_imagen->url = $request->imagenes[$e]['url'];
                $modificar_imagen->save();
            }
        }

        $resultado = Hotel::where('id', $modificar_hotel->id)
        ->with('tipo_habitaciones')
        ->with('imagenes')->get();

        return $resultado;

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $eliminar_hotel = Hotel::findOrFail($request->id_hotel)->delete();
        abort(404);
    }
}
