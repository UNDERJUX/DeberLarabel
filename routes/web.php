<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BossController;

// Ruta principal - Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Rutas RESTful para el catálogo de jefes
// Genera automáticamente: GET, POST, PUT, DELETE
Route::resource('bosses', BossController::class);
