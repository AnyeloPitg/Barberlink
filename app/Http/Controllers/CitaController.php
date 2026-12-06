<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Factura;
use App\Models\Servicio;
use App\Models\Barbero;
use App\Services\AgendaService;
use Illuminate\Http\Request;
use App\Models\Atencion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\usuarios;
use App\Models\Agenda;

class CitaController
{
    /**
     * Muestra el formulario de reserva.
     */
    public function crear(Request $request)
    {
        $servicios = Servicio::where('activo', 1)->orderBy('nombre')->get();
        $barberos  = Barbero::where('activo', 1)->orderBy('nombre')->get();

        // Si viene con parámetros (servicio/barbero/fecha precargados)
        $idservicioPre = $request->query('servicio');
        $idbarberoPre  = $request->query('barbero');
        $fechaPre      = $request->query('fecha');

        return view('citas.crear', compact(
            'servicios', 'barberos',
            'idservicioPre', 'idbarberoPre', 'fechaPre'
        ));
    }

    /**
     * Endpoint AJAX: devuelve slots libres según servicio + barbero + fecha.
     */
      /**
     * Devuelve los barberos disponibles en una fecha/hora dada.
     */
   /**
 * Endpoint AJAX: devuelve slots libres según servicios + barbero + fecha.
 */
public function disponibilidad(Request $request)
{
    $request->validate([
        'idservicios' => 'required|array|min:1',
        'idservicios.*' => 'integer|exists:servicio,idservicio',
        'idbarbero'  => 'required|integer|exists:barbero,idbarbero',
        'fecha'      => 'required|date|after_or_equal:today',
    ]);

    $slots = AgendaService::slotsLibres(
        idbarbero:   (int) $request->idbarbero,
        fecha:       $request->fecha,
        idservicios: $request->idservicios  // ahora es un array
    );

    return response()->json([
        'slots'   => $slots,
        'vacio'   => empty($slots),
        'mensaje' => empty($slots)
            ? 'No hay horarios disponibles para esta combinación.'
            : count($slots) . ' horarios disponibles.'
    ]);
}

    /**
     * Guarda la cita tras validar solapamiento.
     */
  /**
 * Guarda la cita con múltiples servicios (Fase 2).
 * Crea: cita + atenciones (una por servicio) + factura.
 */
public function guardar(Request $request)
{
    // 1. Validación para múltiples servicios
    $request->validate([
        'idservicios' => 'required|array|min:1',
        'idservicios.*' => 'integer|exists:servicio,idservicio',
        'idbarbero'  => 'required|integer|exists:barbero,idbarbero',
        'fecha'      => 'required|date|after_or_equal:today',
        'hora'       => 'required|date_format:H:i',
        'notas'      => 'nullable|string|max:500',
    ], [
        // Mensajes personalizados en español
        'idservicios.required' => 'Debes seleccionar al menos un servicio.',
        'idservicios.min'      => 'Debes seleccionar al menos un servicio.',
        'idbarbero.required'   => 'Debes seleccionar un barbero.',
        'fecha.required'       => 'Debes seleccionar una fecha.',
        'fecha.after_or_equal' => 'La fecha debe ser hoy o posterior.',
        'hora.required'        => 'Debes seleccionar un horario disponible.',
    ]);

    // 2. Calcular duración total y precio total
    $servicios = Servicio::whereIn('idservicio', $request->idservicios)->get();
    
    $duracionTotal = $servicios->sum(function ($s) {
        return Cita::duracionConMargen((int) $s->duracion);
    });
    
    $precioTotal = $servicios->sum('precio');

    // 3. Calcular hora_fin
    $horaInicio = \Carbon\Carbon::parse($request->hora);
    $horaFin    = $horaInicio->copy()->addMinutes($duracionTotal)->format('H:i');

    // 4. Validar solapamiento (con la duración total)
    if (Cita::haySolapamiento(
        idbarbero:  (int) $request->idbarbero,
        fecha:      $request->fecha,
        horaInicio: $request->hora,
        horaFin:    $horaFin
    )) {
        return back()
            ->withInput()
            ->withErrors(['hora' => 'Ese horario ya está ocupado. Elige otro.']);
    }

    // 5. Transacción atómica: cita + atenciones + factura
    try {
        DB::beginTransaction();

        // 5a. Crear la cita (idservicio = NULL porque hay varios)
        $cita = Cita::create([
            'idcliente'     => Auth::id(),
            'idbarbero'     => (int) $request->idbarbero,
            'idservicio'    => null,  // ← NULL porque usamos atenciones
            'fecha'         => $request->fecha,
            'hora_inicio'   => $request->hora,
            'hora_fin'      => $horaFin,
            'duracion_real' => $duracionTotal,
            'estado'        => 'P',
            'estado_pago'   => 'P',
            'notas'         => $request->notas ?? null,
        ]);

        // 5b. Crear una atencion por cada servicio elegido
        foreach ($servicios as $servicio) {
            Atencion::create([
                'idcita'     => $cita->idcita,
                'idservicio' => $servicio->idservicio,
                'precio'     => $servicio->precio,
                'duracion'   => $servicio->duracion,
            ]);
        }

        // 5c. Generar factura automáticamente
        $factura = Factura::generarDesdeCita($cita, $precioTotal);
        $cita->idfactura = $factura->idfactura;
        $cita->save();

        DB::commit();

        return redirect()->route('citas.mis')
            ->with('status', '¡Cita agendada con éxito! Te esperamos el ' .
                    \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') . ' a las ' . $cita->hora_inicio . '.');

    } catch (\Exception $e) {
    DB::rollBack();
    // TEMPORAL: mostrar el error real
    return back()
        ->withInput()
        ->withErrors(['general' => 'Error: ' . $e->getMessage()]);
}
}

    /**
     * Lista las citas del cliente logueado.
     */
    public function misCitas()
    {
        $citas = Cita::where('idcliente', Auth::id())
            ->with(['barbero', 'servicio', 'factura'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora_inicio', 'desc')
            ->get();

        return view('citas.mis', compact('citas'));
    }

    /**
     * Cancelar una cita (solo si está en estado P o C).
     */
    public function cancelar($idcita)
    {
        $cita = Cita::where('idcita', $idcita)
            ->where('idcliente', Auth::id())
            ->firstOrFail();

        if (!in_array($cita->estado, ['P', 'C'])) {
            return back()->withErrors(['estado' => 'Solo puedes cancelar citas pendientes o confirmadas.']);
        }

        $cita->estado = 'X';
        $cita->save();

        // Si tiene factura pendiente, marcarla como cancelada
        if ($cita->factura && $cita->factura->estado === 'P') {
            $cita->factura->estado = 'C';
            $cita->factura->save();
        }

        return back()->with('status', 'Cita cancelada correctamente.');
    }

/**
 * Muestra la agenda del barbero logueado.
 */
public function miAgenda()
{
    $idbarbero = auth()->user()->barbero->idbarbero ?? null;

    if (!$idbarbero) {
        return back()->withErrors(['error' => 'No tienes perfil de barbero vinculado.']);
    }

    $agenda = Agenda::where('idbarbero', $idbarbero)
        ->where('fecha', '>=', today())
        ->orderBy('fecha')
        ->get();

    return view('barbero.agenda', compact('agenda'));
}

/**
 * Guarda o actualiza el horario del barbero para un día.
 */
public function guardarAgenda(Request $request)
{
    $request->validate([
        'idbarbero'  => 'required|integer|exists:barbero,idbarbero',
        'fecha'      => 'required|date|after_or_equal:today',
        'horainicio' => 'required|date_format:H:i',
        'horafin'    => 'required|date_format:H:i|after:horainicio',
    ]);

    // Verificar que el barbero sea el usuario logueado (o admin)
    $user = auth()->user();
    if ($user->rol === 'barbero' && $user->barbero->idbarbero != $request->idbarbero) {
        return back()->withErrors(['error' => 'No puedes editar la agenda de otro barbero.']);
    }

    // Buscar si ya existe registro para ese día
    $agenda = Agenda::where('idbarbero', $request->idbarbero)
        ->where('fecha', $request->fecha)
        ->first();

    if ($agenda) {
        // Actualizar
        $agenda->update([
            'horainicio' => $request->horainicio,
            'horafin'    => $request->horafin,
        ]);
        $mensaje = 'Horario actualizado correctamente.';
    } else {
        // Crear nuevo
        Agenda::create([
            'idbarbero'  => (int) $request->idbarbero,
            'fecha'      => $request->fecha,
            'horainicio' => $request->horainicio,
            'horafin'    => $request->horafin,
        ]);
        $mensaje = 'Horario agregado correctamente.';
    }

    return back()->with('status', $mensaje);
}

/**
 * Elimina el horario de un día (el barbero no trabaja ese día).
 */
public function eliminarAgenda($idagenda)
{
    $agenda = Agenda::findOrFail($idagenda);
    $user   = auth()->user();

    // Solo el propio barbero o admin pueden eliminar
    if ($user->rol === 'barbero') {
        // Verificar que el barbero sea el dueño de esa agenda
        if (!$user->barbero || $user->barbero->idbarbero != $agenda->idbarbero) {
            return back()->withErrors(['error' => 'No puedes eliminar la agenda de otro barbero.']);
        }
    }

    $agenda->delete();

    return back()->with('status', 'Horario eliminado. Ese día aparecerás como no disponible.');
}

/**
 * Muestra el detalle de una cita específica.
 * Solo el dueño de la cita puede verla.
 */
public function detalle($idcita)
{
    $cita = Cita::where('idcita', $idcita)
        ->where('idcliente', Auth::id())
        ->with(['barbero', 'atenciones.servicio', 'factura'])
        ->firstOrFail();

    return view('citas.detalle', compact('cita'));
}
}