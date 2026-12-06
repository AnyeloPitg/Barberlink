<?php

namespace App\Http\Controllers;

use App\Models\servicio;
use App\Models\barbero;

class serviciocontroller 
{
 public function mostrar()
{
    $servicios = servicio::where('activo', 1)->orderBy('nombre')->get();
    $barberos  = barbero::orderBy('nombre')->get();

    return view('index', compact('servicios', 'barberos'));
}
}