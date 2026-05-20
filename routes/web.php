<?php

use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\LoginedController;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [RegisteredUserController::class, 'create'])->middleware('guest');

Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('guest');

Route::get('/login', [LoginedController::class, 'create'])->middleware('guest');

Route::post('/login', [LoginedController::class, 'store'])->middleware('guest');

Route::post('/logout', [LoginedController::class, 'destroy'])->middleware('auth');
