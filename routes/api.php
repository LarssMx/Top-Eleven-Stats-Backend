<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\PlayerController;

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
 * Route::apiResource('/clubs', ClubController::class);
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
 * Para las rutas personalizadas como la anterior, siempre tiene que estar a el inicio
 * en el orden de las rutas 
 * 1 - Rutas personalizadas
 * 2 - Rutas CRUD
 * esto para evitar confuciones por parte de laravel
 * 
*/
// Rutas protegidas con autenticación (requieren token)
Route::middleware('auth:sanctum')->group(function () {
    // Funciones fuera del CRUD
    Route::get('/player/filter', [PlayerController::class, 'getPlayerPosition']);
    // http://localhost:8000/api/players/filter?position=ST

    // Funciones CRUD Auth
    Route::get('/auth', [UserController::class, 'index']);  // Listar usuarios (requiere auth)
    Route::get('/auth/{id}', [UserController::class, 'show']);  // Mostrar usuario (requiere auth)
    Route::put('/auth/{id}', [UserController::class, 'update']);  // Actualizar usuario (requiere auth)
    Route::delete('/auth/{id}', [UserController::class, 'destroy']);  // Eliminar usuario (requiere auth)
    
    // Funciones CRUD Club
    Route::get('/clubs', [ClubController::class, 'index']);  // Listar clubes (requiere auth)
    Route::get('/clubs/{id}', [ClubController::class, 'show']);  // Mostrar club (requiere auth)
    Route::post('/clubs', [ClubController::class, 'store']);  // Crear club (requiere auth)
    Route::put('/clubs/{id}', [ClubController::class, 'update']);  // Actualizar club (requiere auth)
    Route::delete('/clubs/{id}', [ClubController::class, 'destroy']); // Eliminar club (requiere auth)
    
    // Funciones CRUD Player
    Route::get('/player', [PlayerController::class, 'index']);  // Listar clubes (requiere auth)
    Route::get('/player/{id}', [PlayerController::class, 'show']);  // Mostrar club (requiere auth)
    Route::post('/player', [PlayerController::class, 'store']);  // Crear club (requiere auth)
    Route::put('/player/{id}', [PlayerController::class, 'update']);  // Actualizar club (requiere auth)
    Route::delete('/player/{id}', [PlayerController::class, 'destroy']); // Eliminar club (requiere auth)
});

// Rutas públicas (no requieren token)
Route::post('/auth', [UserController::class, 'store']);  // Crear usuario (público, para registro)
Route::post('/auth/login', [UserController::class, 'login']);  // Iniciar sesión (público)
