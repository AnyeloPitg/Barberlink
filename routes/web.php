<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\logoutcontroller;
use App\Http\Controllers\recoverypasswordcontroller;
use App\Http\Controllers\registercontroller;

// ---------- Rutas públicas ----------
Route::get('/', function () {
    return view('index');
}); //ruta predeterminada del proyecto

// ---------- Rutas de vistas ----------
Route::view('/index', 'index')->name('index'); //ruta a la pagina principal
Route::view('/login', 'auth.login')->name('login'); //vista de inicio de sesion
Route::view('/register', 'auth.register')->name('register'); //vista de registro

// ---------- Paneles (solo logueados) ----------
Route::view('/hclient', 'livewire.dashboards.cliente')->middleware('auth')->name('hclient'); //panel cliente
Route::view('/hbarbero', 'livewire.dashboards.barbero')->middleware('auth')->name('hbarbero'); //panel barbero
Route::view('/hadmin', 'livewire.dashboards.admin')->middleware('auth')->name('hadmin'); // panel administrador

// ---------- Autenticación ----------
Route::post('/validate-register', [registercontroller::class, 'Register'])->name('validate-register'); //formulario de registro
Route::post('/validate-login', [logincontroller::class, 'Login'])->name('validate-login'); //formulario de inicio de sesion
Route::post('/logout', [logoutcontroller::class, 'Logout'])->name('logout'); //Metodo para cerrar sesion

// ---------- Recuperación de contraseña ----------
Route::view('/forgot-password', 'auth.recover-password')->name('password.request'); // Muestra el formulario de recuperación
Route::post('/forgot-password', [recoverypasswordcontroller::class, 'sendResetLink'])->name('password.email'); // Envía el enlace de recuperación al correo del usuario
Route::get('/reset-password/{token}', [recoverypasswordcontroller::class, 'showResetForm'])->name('password.reset'); // Muestra el formulario de restablecimiento de contraseña con el token
Route::post('/reset-password', [recoverypasswordcontroller::class, 'resetPassword'])->name('password.update'); // Procesa el restablecimiento de contraseña y actualiza la contraseña del usuario