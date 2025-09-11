<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

Route::post('/api/json/store', [MainController::class, 'store']);