<?php

namespace App\Http\Controllers;

use App\Models\ReservasVuelo;
use Illuminate\Http\Request;

class ReservasVueloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reserva_vuelo = ReservasVuelo::All();
        return $reserva_vuelo;
    }

    public function lista()
{
    $fecha_actual = date('Y-m-d');
    
    $lista_reservas = ReservasVuelo::where([
        ['fecha_salida', '>=', $fecha_actual]
    ])
    ->select(
        'reservas_vuelos.id',
        'reservas_vuelos.tipo_vuelo',
        'reservas_vuelos.fecha_salida',
        'reservas_vuelos.hora_salida',
        'reservas_vuelos.fecha_regreso',
        'reservas_vuelos.hora_regreso',
        'reservas_vuelos.ciudad_salida',
        'reservas_vuelos.ciudad_destino',
        'reservas_vuelos.clase_vuelo',
        'reservas_vuelos.total_adultos',
        'reservas_vuelos.total_niños',
        'reservas_vuelos.vuelo',
    )
    ->orderBy('fecha_salida', 'ASC')
    ->paginate(5);

    return $lista_reservas;
}


    public function vistareservar($id)
    {
        return view('reservar_vuelo', compact('id'));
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
        $reservar_vuelo = new ReservasVuelo();
        $reservar_vuelo->tipo_vuelo = $request->tipo_vuelo;
        $reservar_vuelo->fecha_salida = $request->fecha_salida;
        $reservar_vuelo->hora_salida = $request->hora_salida;
        $reservar_vuelo->fecha_regreso = $request->fecha_regreso;
        $reservar_vuelo->hora_regreso = $request->hora_regreso;
        $reservar_vuelo->ciudad_salida = $request->ciudad_salida;
        $reservar_vuelo->ciudad_destino = $request->ciudad_destino;
        $reservar_vuelo->clase_vuelo = $request->clase_vuelo;
        $reservar_vuelo->total_adultos = $request->total_adultos;
        $reservar_vuelo->total_niños = $request->total_niños;
        $reservar_vuelo->vuelo = $request->vuelo;
        $reservar_vuelo->save();

        return $reservar_vuelo;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ReservasVuelo  $reservasVuelo
     * @return \Illuminate\Http\Response
     */
    public function show(ReservasVuelo $reservasVuelo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ReservasVuelo  $reservasVuelo
     * @return \Illuminate\Http\Response
     */
    public function edit(ReservasVuelo $reservasVuelo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ReservasVuelo  $reservasVuelo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ReservasVuelo $reservasVuelo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ReservasVuelo  $reservasVuelo
     * @return \Illuminate\Http\Response
     */
    public function destroy(ReservasVuelo $reservasVuelo)
    {
        //
    }
}
