<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\JsonController;
use App\Http\Controllers\LoginController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;


Route::get('/', function () {
    return view('welcome');
});


Route::post('/api/json/store', [MainController::class, 'store'])->withoutMiddleware([VerifyCsrfToken::class]);

Route::get('/api/json/sync', [JsonController::class, 'sync']);

Route::get('/api/json/sync/ingore', [JsonController::class, 'syncIngore']);

Route::post('/api/login', [LoginController::class, 'login']);