<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/revisiones', [ConsultasController::class, 'verRevisiones']);
Route::get('/consulta', [ConsultasController::class, 'consultaAnidada']);
Route::get('/cliente', [ConsultasController::class, 'verCliente']);
Route::get('/coches', [ConsultasController::class, 'verCoches']);
Route::get('/cliente/{id}', [ConsultasController::class, 'buscarCliente']);

