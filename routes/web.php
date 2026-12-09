<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/get-result', [App\Http\Controllers\ResultController::class, 'getResult']);