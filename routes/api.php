<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/ping', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'Backend Laravel funcionando 🚀'
    ]);
});

/**
 * ::apiResourse genera las 5 rutas basicas GET, POST, GET by id, PUT|PATCH y DELETE.
 * en caso de querer hacer algo especifico se tiene que declarar aparte
 * 
 * Ejemplo.
 * Route::get('/users/search/{name}', [UserController::class, 'search']);
 * 
*/
Route::apiResource('/auth', UserController::class);
