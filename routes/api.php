<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\controller_api;

Route::controller(controller_api::class)->group(function () {

    // Públicas
    Route::get('saludo', 'saludo');
    Route::post('login', 'login');
    Route::post('registroUsuario', 'register');
    
    Route::get('obtenerProductos/{id_producto?}', 'obtenerProductos');
    Route::post('registrarProducto', 'registrarProducto');
    Route::post('registrarVenta', 'registrarVenta');
    Route::get('obtenerVentas', 'obtenerVentas');
    
    // Protegidas
    Route::middleware('auth:api')->group(function () {
        
        Route::post('logout', 'logout');
        Route::get('validarSesion', 'validarSesion');
        


    });
});