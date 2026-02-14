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
 * Como Laravel identifica que metodo usar? atra ves del verbo HTTP.
 * GET   -> index, show
 * POST  -> store
 * PUT   -> update
 * PATCH -> update
 * DELETE-> destroy
 * 
 * Ejemplo especifico.
 * Route::get('/users/search/{name}', [UserController::class, 'search']);
 * 
*/
// Rutas protegidas con autenticación (requieren token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth', [UserController::class, 'index']);  // Listar usuarios (requiere auth)
    Route::get('/auth/{id}', [UserController::class, 'show']);  // Mostrar usuario (requiere auth)
    Route::put('/auth/{id}', [UserController::class, 'update']);  // Actualizar usuario (requiere auth)
    Route::delete('/auth/{id}', [UserController::class, 'destroy']);  // Eliminar usuario (requiere auth)
});

// Rutas públicas (no requieren token)
Route::post('/auth', [UserController::class, 'store']);  // Crear usuario (público, para registro)
Route::post('/auth/login', [UserController::class, 'login']);  // Iniciar sesión (público)
