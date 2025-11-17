<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultaController;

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

// --- rutas para nuestra guia de consultas ---

// ruta para el ejercicio 1: insertar datos
// cuando visitemos la url '/insertar', se ejecutara el metodo 'insertarDatos'
Route::get('/insertar', [ConsultaController::class, 'insertarDatos']);
Route::get('/ejercicio2', [ConsultaController::class, 'ejercicio2']);
Route::get('/ejercicio3', [ConsultaController::class, 'ejercicio3']);
Route::get('/ejercicio4', [ConsultaController::class, 'ejercicio4']);
Route::get('/ejercicio5', [ConsultaController::class, 'ejercicio5']);
Route::get('/ejercicio6', [ConsultaController::class, 'ejercicio6']);
Route::get('/ejercicio7', [ConsultaController::class, 'ejercicio7']);
Route::get('/ejercicio8', [ConsultaController::class, 'ejercicio8']);
Route::get('/ejercicio9', [ConsultaController::class, 'ejercicio9']);
Route::get('/ejercicio10', [ConsultaController::class, 'ejercicio10']);