<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\logoutcontroller;
use App\Http\Controllers\recoverypasswordcontroller;
use App\Http\Controllers\registercontroller;
use App\Http\Controllers\accesscontroller;
use App\Http\Controllers\reservarcontroller;
use App\Http\Controllers\serviciocontroller;
use App\Http\Controllers\admincontroller;
use App\Http\Controllers\barberocontroller;
use App\Http\Controllers\CitaController;
use App\Services\AgendaService;
use App\Models\barbero;
use App\Models\Cita;
use App\Models\Factura;
use App\Models\Agenda;


// ---------- Públicas ----------
Route::get('/', [serviciocontroller::class, 'mostrar']);
Route::get('/index', [serviciocontroller::class, 'mostrar'])->name('index'); //ruta predeterminada del proyecto


// ---------- Vistas ----------
Route::view('/login', 'auth.login')->name('login'); //vista de inicio de sesion
Route::view('/register', 'auth.register')->name('register'); //vista de registro

// ---------- Tableros ----------
Route::view('/hclient', 'dashboards.cliente')->middleware('auth')->name('hclient'); //Tablero cliente
Route::view('/hbarbero', 'dashboards.barbero')->middleware('auth')->name('hbarbero'); //Tablero barbero
Route::view('/hadmin', 'dashboards.admin')->middleware('auth')->name('hadmin'); // Tablero administrador

// ---------- Registro ----------
Route::post('/validate-register', [registercontroller::class, 'Register'])->name('validate-register'); //formulario de registro
Route::post('/logout', [logoutcontroller::class, 'Logout'])->name('logout'); //Metodo para cerrar sesion

// ---------- Autenticación OTP ----------
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [accesscontroller::class, 'sendCode'])->name('login.send');
Route::view('/verify-code', 'auth.verify-code')->name('login.verify');
Route::post('/verify-code', [accesscontroller::class, 'verifyCode'])->name('login.verify.check');



// ---------- Reserva (preview) ----------
Route::get('/reservar/{id}', [reservarcontroller::class, 'show'])
    ->middleware(['auth', 'rol:cliente'])   // ← solo clientes pasan
    ->name('reservar.show');

// ---------- Gestión de administrador ----------
Route::get('/admin/usuarios/{id}/editar', [admincontroller::class, 'editarUsuario'])
    ->middleware(['auth', 'rol:administrador'])->name('admin.usuario.editar');
Route::post('/admin/usuarios/{id}', [admincontroller::class, 'actualizarUsuario'])
    ->middleware(['auth', 'rol:administrador'])->name('admin.usuario.update');

Route::get('/admin/barberos/{id}/editar', [admincontroller::class, 'editarBarbero'])
    ->middleware(['auth', 'rol:administrador'])->name('admin.barbero.editar');
Route::post('/admin/barberos/{id}', [admincontroller::class, 'actualizarBarbero'])
    ->middleware(['auth', 'rol:administrador'])->name('admin.barbero.update');

// ---------- Servicios: admin edita todo, barbero solo la foto ----------
Route::get('/admin/servicios/{id}/editar', [admincontroller::class, 'editarServicio'])
    ->middleware(['auth', 'rol:administrador,barbero'])->name('admin.servicio.editar');
Route::post('/admin/servicios/{id}', [admincontroller::class, 'actualizarServicio'])
    ->middleware(['auth', 'rol:administrador,barbero'])->name('admin.servicio.update');

Route::get('/admin/usuarios', [admincontroller::class, 'listarUsuarios'])
    ->middleware(['auth', 'rol:administrador'])->name('admin.usuarios');

Route::get('/admin/servicios', [admincontroller::class, 'listarServicios'])
    ->middleware(['auth', 'rol:administrador'])->name('admin.servicios');

Route::middleware(['auth', 'rol:administrador'])->group(function () {
    // ... otras rutas de admin
    
    // Gestión de barberos
    Route::get('/admin/barberos/{idbarbero}/editar', [AdminController::class, 'editarBarbero'])
        ->name('admin.barberos.editar');
    Route::post('/admin/barberos/{idbarbero}', [AdminController::class, 'actualizarBarbero'])
        ->name('admin.barberos.actualizar');
});

//rutas barbero

Route::get('/barbero/perfil', [barberocontroller::class, 'perfil'])
    ->middleware(['auth', 'rol:barbero'])->name('barbero.perfil');

Route::post('/barbero/perfil', [barberocontroller::class, 'actualizarPerfil'])
    ->middleware(['auth', 'rol:barbero'])->name('barbero.perfil.update');

Route::get('/barbero/servicios', [barberocontroller::class, 'servicios'])
    ->middleware(['auth', 'rol:barbero'])->name('barbero.servicios');

Route::get('/debug-foto', function () {
    foreach (barbero::orderBy('idbarbero')->get() as $b) {
        echo '<b>', $b->idbarbero, ' · ', $b->nombre, '</b> | ',
             'foto = ', var_export($b->foto, true), ' | ',
             'existe en disco = ', var_export($b->foto ? file_exists(public_path($b->foto)) : false, true), ' | ',
             'url = ', $b->foto ? asset($b->foto) : '-',
             '<br>';
              }});


// ============================================
// MÓDULO DE CITAS (solo clientes)
// ============================================


    Route::middleware(['auth', 'rol:cliente'])->group(function () {
    Route::get('/reservar', [CitaController::class, 'crear'])->name('citas.crear');
    Route::post('/reservar', [CitaController::class, 'guardar'])->name('citas.guardar');
    Route::post('/citas/disponibilidad', [CitaController::class, 'disponibilidad'])->name('citas.disponibilidad');
    Route::get('/mis-citas', [CitaController::class, 'misCitas'])->name('citas.mis');
    
    // ✅ NUEVAS RUTAS
    Route::get('/mis-citas/{idcita}', [CitaController::class, 'detalle'])->name('citas.detalle');
    Route::post('/mis-citas/{idcita}/cancelar', [CitaController::class, 'cancelar'])->name('citas.cancelar');
});
// ============================================
// AGENDA DEL BARBERO
// ============================================
Route::middleware(['auth', 'rol:barbero'])->group(function () {
    Route::get('/barbero/agenda', [CitaController::class, 'miAgenda'])
        ->name('barbero.agenda');
    Route::post('/barbero/agenda', [CitaController::class, 'guardarAgenda'])
        ->name('barbero.agenda.guardar');
   Route::delete('/barbero/agenda/{idagenda}/eliminar', [CitaController::class, 'eliminarAgenda'])
    ->name('barbero.agenda.eliminar');
});