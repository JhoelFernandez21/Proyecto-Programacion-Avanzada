<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PaginaController;

use App\Http\Controllers\ProductoController;

/*
|--------------------------------------------------------------------------
| PROYECTO FINAL — SIS-500 Programación Avanzada
|--------------------------------------------------------------------------
*/

/* ================= RUTA 1 ================= */

Route::get('/', [PaginaController::class, 'inicio'])
    ->name('inicio');

/* ================= RUTA 2 ================= */

Route::get('/sobre-mi', [PaginaController::class, 'sobreMi'])
    ->name('sobre-mi');

/* ================= RUTA 3 ================= */

Route::get('/materias', [PaginaController::class, 'materias'])
    ->name('materias');

/* ================= RUTA 4 ================= */

Route::get('/contacto', [PaginaController::class, 'contacto'])
    ->name('contacto');

/* ================= RUTA 5 ================= */

Route::post('/contacto', [PaginaController::class, 'procesarContacto'])
    ->name('contacto.procesar');

/* ================= NUEVO MODULO PRODUCTOS ================= */

Route::get('/productos', [ProductoController::class, 'index'])
    ->name('productos.index');