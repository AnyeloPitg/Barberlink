<?php

namespace App\Services;

use App\Models\Agenda;
use App\Models\Cita;
use App\Models\Servicio;
use Carbon\Carbon;

class AgendaService
{
    private const MARGEN = 10; // minutos de limpieza entre citas
    private const SLOT   = 15; // cada cuánto se ofrecen horarios (minutos)

    /**
     * Devuelve los slots libres para un barbero en una fecha dada,
     * respetando su horario real de la tabla `agenda`.
     */
   /**
 * Devuelve los slots libres para un barbero en una fecha dada,
 * considerando la duración total de TODOS los servicios elegidos.
 *
 * @param int    $idbarbero
 * @param string $fecha
 * @param array  $idservicios  Array de IDs de servicios (ej: [1, 5, 10])
 * @return array ['09:00', '09:15', ...]
 */
public static function slotsLibres(
    int    $idbarbero,
    string $fecha,
    array  $idservicios
): array {
    // 1. Validar que haya al menos un servicio
    if (empty($idservicios)) return [];

    // 2. Calcular duración total: suma de (duracion + margen) por cada servicio
    $servicios = Servicio::whereIn('idservicio', $idservicios)->get();
    if ($servicios->isEmpty()) return [];

    $duracionTotal = $servicios->sum(function ($s) {
        return Cita::duracionConMargen((int) $s->duracion);
    });

    // 3. Consultar la agenda del barbero para ese día
    $horario = Agenda::horarioDelDia($idbarbero, $fecha);
    if (!$horario) return [];

    $apertura = Carbon::parse($horario->horainicio);
    $cierre   = Carbon::parse($horario->horafin);

    // Si el servicio total no cabe en el horario, no hay slots
    if ($apertura->copy()->addMinutes($duracionTotal)->gt($cierre)) {
        return [];
    }

    // 4. Obtener citas ya agendadas ese día
    $ocupados = Cita::where('idbarbero', $idbarbero)
        ->where('fecha', $fecha)
        ->whereIn('estado', ['P', 'C', 'E'])
        ->orderBy('hora_inicio')
        ->get(['hora_inicio', 'hora_fin']);

    // 5. Generar slots cada 15 minutos
    $slots = [];
    $candidato = $apertura->copy();

    while ($candidato->copy()->addMinutes($duracionTotal)->lte($cierre)) {
        $inicioStr    = $candidato->format('H:i');
        $finCandidato = $candidato->copy()->addMinutes($duracionTotal)->format('H:i');

        // ¿Choca con alguna cita existente?
        $choca = $ocupados->contains(function ($cita) use ($inicioStr, $finCandidato) {
            return $inicioStr < $cita->hora_fin && $finCandidato > $cita->hora_inicio;
        });

        if (!$choca) {
            $slots[] = $inicioStr;
        }

        $candidato->addMinutes(self::SLOT);
    }

    return $slots;
}

 
}