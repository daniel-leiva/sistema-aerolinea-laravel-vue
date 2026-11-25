<?php

namespace App\Http\Controllers;

use App\Models\TransaccionVuelo;
use Illuminate\Http\Request;

class TransaccionVueloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        if($request->metodo_pago == 'Tarjeta de Crédito' || $request->metodo_pago == 'Paypal' || $request->metodo_pago == 'Transferencia'){
            $transaccion_vuelo = new TransaccionVuelo();
            $transaccion_vuelo->titulo_usuario = $request->titulo_contacto;
            $transaccion_vuelo->nombres = $request->nombre_contacto;
            $transaccion_vuelo->apellidos = $request->apellido_contacto;
            $transaccion_vuelo->email = $request->email;
            $transaccion_vuelo->telefono = $request->telefono;
            $transaccion_vuelo->metodo_pago = $request->metodo_pago;
            $transaccion_vuelo->reserva = $request->reserva;
        }

        if($request->metodo_pago == 'Tarjeta de Crédito'){
            $transaccion_vuelo->nombre_tarjeta = $request->nombre_tarjeta;
            $transaccion_vuelo->numero_tarjeta = $request->numero_tarjeta;
            $transaccion_vuelo->ccv_tarjeta = $request->ccv_tarjeta;
        }
        $transaccion_vuelo->save();

        $resultado = TransaccionVuelo::where('id', $transaccion_vuelo->id)->get();

        return $resultado;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TransaccionVuelo  $transaccionVuelo
     * @return \Illuminate\Http\Response
     */
    public function show(TransaccionVuelo $transaccionVuelo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TransaccionVuelo  $transaccionVuelo
     * @return \Illuminate\Http\Response
     */
    public function edit(TransaccionVuelo $transaccionVuelo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TransaccionVuelo  $transaccionVuelo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TransaccionVuelo $transaccionVuelo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TransaccionVuelo  $transaccionVuelo
     * @return \Illuminate\Http\Response
     */
    public function destroy(TransaccionVuelo $transaccionVuelo)
    {
        //
    }
}
