<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\ThemeController;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Services\BlogService;
use App\Services\ThemeService;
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

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard')->middleware('auth');

Route::post('/themes',[ThemeController::class,'store'])->name('themes')->middleware('auth');

Route::post('/classes',[ClasseController::class,'store'])->name('classes.store')->middleware('auth');

Route::post('/classes/{classe}/eleves',[EleveController::class,'store'])->name('eleves.store')->middleware('auth')->whereNumber('classe');

Route::post('/eleves/{eleve}/bulletins',[BulletinController::class,'store'])->name('bulletins.store')->middleware('auth')->whereNumber('eleve');

Route::get('/bulletins/{bulletin}/pdf',[BulletinController::class,'pdf'])->name('bulletins.pdf')->middleware('auth')->whereNumber('bulletin');

Route::put('/bulletins/{bulletin}',[BulletinController::class,'update'])->name('bulletins.update')->middleware('auth')->whereNumber('bulletin');

Route::put('/eleves/{eleve}',[EleveController::class,'update'])->name('eleves.update')->middleware('auth')->whereNumber('eleve');
