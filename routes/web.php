<?php

use App\Http\Controllers\Api\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/ordem-de-servico/public/{hash}', [PublicController::class, 'showOsQrCode']);
