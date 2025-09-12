<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;


Route::get('/', function () {
    return view('welcome');
});


Route::post('/api/json/store', [MainController::class, 'store'])->withoutMiddleware([VerifyCsrfToken::class]);