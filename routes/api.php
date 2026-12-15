<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\EquipmentApiController;
use App\Http\Controllers\Api\LoanApiController;
use App\Http\Controllers\Api\ReservationApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rotas CRUD para os equipamentos na API
Route::apiResource('equipments', EquipmentApiController::class)->names('api.equipments');

Route::apiResource('reservations', ReservationApiController::class)->names('api.reservations');

// Rota pública para fazer login na API e obter o token
Route::post('/login', [AuthApiController::class, 'login']);

// Rotas protegidas
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthApiController::class, 'logout']);

    // Empréstimos
    Route::get('/loans', [LoanApiController::class, 'index']);
    Route::post('/loans', [LoanApiController::class, 'store']);
    Route::put('/loans/{loan}', [LoanApiController::class, 'update']);

});
