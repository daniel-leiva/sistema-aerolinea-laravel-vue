<?php

namespace App\Http\Controllers;

use App\Models\TransaccionHotel;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Http\Request;

class TransaccionHotelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $transaccion_hotel = TransaccionHotel::All();
        return $transaccion_hotel;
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
        if($request->metodo_pago == "Tarjeta de Crédito" || $request->metodo_pago == "Paypal" || $request->metodo_pago == "Transferencia"){
            $transaccion_hotel = new TransaccionHotel();
            $transaccion_hotel->titulo_usuario = $request->titulo_usuario;
            $transaccion_hotel->nombres = $request->nombre_contacto;
            $transaccion_hotel->apellidos = $request->apellido_contacto;
            $transaccion_hotel->email = $request->email;
            $transaccion_hotel->telefono = $request->telefono;
            $transaccion_hotel->metodo_pago = $request->metodo_pago;
        }
        if($request->metodo_pago == 'Tarjeta de Crédito'){
            $transaccion_hotel->nombre_tarjeta = $request->nombre_tarjeta;
            $transaccion_hotel->numero_tarjeta = $request->numero_tarjeta;
            $transaccion_hotel->ccv_tarjeta = $request->ccv_tarjeta;
        }
        $transaccion_hotel->save();

        $resultado = TransaccionHotel::where('id', $transaccion_hotel->id)->get();
        return $resultado;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TransaccionHotel  $transaccionHotel
     * @return \Illuminate\Http\Response
     */
    public function show(TransaccionHotel $transaccionHotel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TransaccionHotel  $transaccionHotel
     * @return \Illuminate\Http\Response
     */
    public function edit(TransaccionHotel $transaccionHotel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TransaccionHotel  $transaccionHotel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TransaccionHotel $transaccionHotel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TransaccionHotel  $transaccionHotel
     * @return \Illuminate\Http\Response
     */
    public function destroy(TransaccionHotel $transaccionHotel)
    {
        //
    }
}
