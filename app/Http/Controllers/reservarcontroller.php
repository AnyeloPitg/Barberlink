<?php

namespace App\Http\Controllers;

use App\Models\servicio;

class reservarcontroller
{
    /**
     * Muestra la vista previa de reserva de un servicio.
     * (La lógica real se implementará en el módulo de citas).
     */
    public function show(int $id)
    {
        $servicio = servicio::findOrFail($id);

        return view('reservar.index', compact('servicio'));
    }
}