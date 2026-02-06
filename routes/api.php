<?php

use App\Http\Controllers\AnimalController;
use App\Http\Controllers\DuenoController;

// rutas para crear, actualizar, mostrar y eliminar 
Route::apiResource('animales', AnimalController::class);
Route::apiResource('duenos', DuenoController::class);