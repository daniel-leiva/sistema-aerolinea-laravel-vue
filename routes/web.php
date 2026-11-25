<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

//Rutas para Aerolineas
Route::get('/api/aerolineas', 'App\Http\Controllers\AerolineaController@index');
Route::post('/api/aerolineas', 'App\Http\Controllers\AerolineaController@store');

//Rutas para Vuelos Aerolineas
Route::get('/api/vuelos/{fecha_salida}/{ciudad_salida}/{ciudad_destino}', 'App\Http\Controllers\VuelosAerolineaController@index');
Route::post('/api/crear_vuelo', 'App\Http\Controllers\VuelosAerolineaController@store');
Route::put('/api/modificar_vuelo', 'App\Http\Controllers\VuelosAerolineaController@update');
Route::delete('/api/eliminar_vuelo', 'App\Http\Controllers\VuelosAerolineaController@destroy');
Route::get('/api/vuelos/lista', 'App\Http\Controllers\VuelosAerolineaController@lista');
Route::get('/api/vuelo/{id}', 'App\Http\Controllers\VuelosAerolineaController@show');

//Rutas para Reservas Vuelos
Route::get('/api/reservas_vuelos', 'App\Http\Controllers\ReservasVueloController@index');
Route::post('/api/reservar_vuelo', 'App\Http\Controllers\ReservasVueloController@store');
Route::get('/reservar_vuelo/{id}', 'App\Http\Controllers\ReservasVueloController@vistareservar');
Route::get('/api/reservas/lista', 'App\Http\Controllers\ReservasVueloController@lista');


//Rutas para Hotel
Route::get('/api/hoteles/{nombre}/{ciudad}', 'App\Http\Controllers\HotelController@index');
Route::post('/api/crear_hotel', 'App\Http\Controllers\HotelController@store');
Route::put('/api/modificar_hotel', 'App\Http\Controllers\HotelController@update');
Route::delete('/api/eliminar_hotel', 'App\Http\Controllers\HotelController@destroy');

//Rutas para Reservar Hotel
Route::get('/api/reservas_hotel', 'App\Http\Controllers\ReservaHotelController@index');
Route::post('/api/reservar_hotel', 'App\Http\Controllers\ReservaHotelController@store');

//Rutas para Transaccion Hotel
Route::get('/api/transacciones', 'App\Http\Controllers\TransaccionHotelController@index');
Route::post('/api/crear_transaccion_hotel', 'App\Http\Controllers\TransaccionHotelController@store');

//Rutas para Transaccion Vuelo
Route::post('/api/crear_transaccion_vuelo', 'App\Http\Controllers\TransaccionVueloController@store');

//Rutas para vistas
Route::get('/inicio', function () {
    return view('inicio');
});

Route::get('/lista_vuelos', function () {
    return view('lista_vuelos');
});

Route::get('/vuelos_reservados', function () {
    return view('vuelos_reservados');
});