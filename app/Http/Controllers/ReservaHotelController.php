<?php

namespace App\Http\Controllers;

use App\Models\ReservaHotel;
use App\Models\ReservaHuesped;
use Illuminate\Http\Request;

class ReservaHotelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reserva_hotel = ReservaHotel::with('huespedes')
        ->with('habitaciones')->get();
        return $reserva_hotel;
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ReservaHotel  $reservaHotel
     * @return \Illuminate\Http\Response
     */
    public function show(ReservaHotel $reservaHotel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ReservaHotel  $reservaHotel
     * @return \Illuminate\Http\Response
     */
    public function edit(ReservaHotel $reservaHotel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ReservaHotel  $reservaHotel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ReservaHotel $reservaHotel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ReservaHotel  $reservaHotel
     * @return \Illuminate\Http\Response
     */
    public function destroy(ReservaHotel $reservaHotel)
    {
        //
    }
}
