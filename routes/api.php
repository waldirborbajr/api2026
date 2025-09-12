<?php

use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\TesteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



// Route::apiResource();

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('login', [LoginController::class, 'index']);
Route::get('info-store', [LoginController::class, 'info']);

// Para teste de rota
Route::get('teste', [TesteController::class, 'teste']);
