<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('index');
});

// Route::get("/ordem-de-servico/public/{hash}", "PublicController@showOsQrCode");
