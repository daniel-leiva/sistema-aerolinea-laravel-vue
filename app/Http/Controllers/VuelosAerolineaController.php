<?php

namespace App\Http\Controllers;

use App\Models\VuelosAerolinea;
use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Driver\Selector;

class VuelosAerolineaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($fecha_salida, $ciudad_salida, $ciudad_destino)
    {
        $vuelo = VuelosAerolinea::where([
            ['fecha_salida', '=', $fecha_salida],
            ['ciudad_salida', '=', $ciudad_salida],
            ['ciudad_destino', '=', $ciudad_destino]
        ])->get();
        return $vuelo;
    }

    public function lista()
    {
        $fecha_actual = date('Y-m-d');
        $lista_vuelos = VuelosAerolinea::where([
            ['fecha_salida', '>=', $fecha_actual]
        ])
        ->join('aerolineas', 'aerolineas.id', 'vuelos_aerolineas.aerolinea')
        ->select(
            'vuelos_aerolineas.id',
            'vuelos_aerolineas.fecha_salida',
            'vuelos_aerolineas.fecha_regreso',
            'vuelos_aerolineas.tiempo_vuelo',
            'vuelos_aerolineas.hora_llegada',
            'vuelos_aerolineas.ciudad_salida',
            'vuelos_aerolineas.ciudad_destino',
            'vuelos_aerolineas.precio',
            'vuelos_aerolineas.codigo',
            'vuelos_aerolineas.hora_salida',
            'aerolineas.nombre as aerolinea'
        )
        ->orderBy('fecha_salida', 'ASC')
        ->paginate(5);

        return $lista_vuelos;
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
        $vuelo = new VuelosAerolinea();
        $prefijo = 'CV';
        $ultimo_registro = VuelosAerolinea::orderBy('id', 'DESC')->first();
        if($ultimo_registro){
            $ultimo_registro = VuelosAerolinea::orderBy('id', 'DESC')->first();
            $vuelo->codigo = $prefijo.$ultimo_registro['id']+1;
        }
        else{
            $ultimo_registro = 1;
            $vuelo->codigo = $prefijo.$ultimo_registro;
        }
        $vuelo->fecha_salida = $request->fecha_salida;
        $vuelo->fecha_regreso = $request->fecha_regreso;
        $vuelo->tiempo_vuelo = $request->tiempo_vuelo;
        $vuelo->hora_llegada = $request->hora_llegada;
        $vuelo->hora_regreso = $request->hora_regreso;
        $vuelo->hora_salida = $request->hora_salida;
        $vuelo->ciudad_salida = $request->ciudad_salida;
        $vuelo->ciudad_destino = $request->ciudad_destino;
        $vuelo->aerolinea = $request->aerolinea;
        $vuelo->precio = $request->precio;
        $vuelo->save();

        return $vuelo;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\VuelosAerolinea  $vuelosAerolinea
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $mostrar_vuelo = VuelosAerolinea::findOrFail($id);
        return $mostrar_vuelo;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\VuelosAerolinea  $vuelosAerolinea
     * @return \Illuminate\Http\Response
     */
    public function edit(VuelosAerolinea $vuelosAerolinea)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\VuelosAerolinea  $vuelosAerolinea
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, VuelosAerolinea $vuelosAerolinea)
    {
        $modificar_vuelo = VuelosAerolinea::findOrFail($request->id_vuelo);
        if($request->has('fecha_salida')){
            $modificar_vuelo->fecha_salida = $request->fecha_salida;
        }

        if($request->has('fecha_regreso')){
            $modificar_vuelo->fecha_regreso = $request->fecha_regreso;
        }

        if($request->has('tiempo_vuelo')){
            $modificar_vuelo->tiempo_vuelo = $request->tiempo_vuelo;
        }

        if($request->has('hora_llegada')){
            $modificar_vuelo->hora_llegada = $request->hora_llegada;
        }

        if($request->has('ciudad_salida')){
            $modificar_vuelo->ciudad_salida = $request->ciudad_salida;
        }

        if($request->has('ciudad_destino')){
            $modificar_vuelo->ciudad_destino = $request->ciudad_destino;
        }

        if($request->has('precio')){
            $modificar_vuelo->precio = $request->precio;
        }

        $modificar_vuelo->save();

        return $modificar_vuelo;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\VuelosAerolinea  $vuelosAerolinea
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, VuelosAerolinea $vuelosAerolinea)
    {
        $eliminar_vuelo = VuelosAerolinea::findOrFail($request->id_vuelo)->delete();
        return abort(404);
    }
}
