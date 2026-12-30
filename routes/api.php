<?php

use App\Http\Controllers\AuthController;
use App\Http\Requests\BlogRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/jul',AuthController::class . '@doRegister');

Route::post('/login',AuthController::class . '@doLogin');


