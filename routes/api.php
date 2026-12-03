<?php

use App\Http\Controllers\LibroController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrestamoController;


Route::apiResource('libros', LibroController::class);
Route::get('/prestamos', [PrestamoController::class, 'index']);
Route::post('/prestamos', [PrestamoController::class, 'store']);
Route::put('/prestamos/{prestamo}/devolver', [PrestamoController::class, 'devolver']);
