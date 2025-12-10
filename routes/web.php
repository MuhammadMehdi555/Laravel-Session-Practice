<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
Route::get('/',[UserController::class,'index'])->name('dashboard');
Route::view('/signup','signup')->name('signup');
Route::view('/login','login')->name('login');
Route::post('signup-submit',[UserController::class,'signupSubmit']);
Route::get('logout',[UserController::class,'logout']);
Route::post('login-submit',[UserController::class,'loginSubmit']);
