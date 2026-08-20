<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\loginController;
use GuzzleHttp\Middleware;
use App\Livewire\Dashboard;

Route::get('/', function () {
    return view('index');
});
Route::view('/login', 'auth.login')->name('login');
Route::view('/index', 'index')->name('index');
Route::view('/register', 'auth.register')->name('register');
Route::view('/hclient', 'dashboards.cliente')->Middleware('auth')->name('hclient');
Route::view('/hbarbero', 'dashboards.barbero')->name('hbarbero');
Route::view('/hadmin', 'dashboards.admin')->name('hadmin');



Route::post('/validate-register', [loginController::class, 'Register'])->name('validate-register');
Route::post('/validate-login', [loginController::class, 'Login'])->name('validate-login');

Route::get('/logout', [loginController::class, 'Logout'])->name('logout');