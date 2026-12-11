<?php

use App\Http\Controllers\AuthController;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');


Route::get('/create', function () {

});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login',AuthController::class.'@doLogin');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');
