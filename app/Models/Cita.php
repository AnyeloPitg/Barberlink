<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cita extends Model
{
    protected $table = 'cita';
    protected $primaryKey = 'idcita';
    public $timestamps = true;

    protected $fillable = [
        'idcliente', 'idbarbero', 'idservicio', 'idfactura',
        'fecha', 'hora_inicio', 'hora_fin', 'duracion_real',
        'estado', 'estado_pago', 'notas',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    /* =========================================================
       RELACIONES
       ========================================================= */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(usuarios::class, 'idcliente');
    }

    public function barbero(): BelongsTo
    {
        return $this->belongsTo(Barbero::class, 'idbarbero');
    }

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class, 'idservicio');
    }

    /* =========================================================
       SCOPES (filtros reutilizables)
       ========================================================= */
    public function scopeDelBarbero($query, int $idbarbero)
    {
        return $query->where('idbarbero', $idbarbero);
    }

    public function scopeDelCliente($query, int $idcliente)
    {
        return $query->where('idcliente', $idcliente);
    }

    public function scopeDelDia($query, string $fecha)
    {
        return $query->where('fecha', $fecha);
    }

    public function scopeActivas($query)
    {
        return $query->whereIn('estado', ['P', 'C', 'E']);
    }

    public function atenciones(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Atencion::class, 'idcita');
}

// Modifica el existente de factura (ya lo tienes, déjalo igual)
public function factura(): HasOne
{
    return $this->hasOne(Factura::class, 'idcita', 'idfactura');
}

    /* =========================================================
       ESTADOS (lectura humana)
       ========================================================= */
    public const ESTADOS = [
        'P' => 'Pendiente',
        'C' => 'Confirmada',
        'E' => 'En curso',
        'T' => 'Terminada',
        'X' => 'Cancelada',
        'N' => 'No asistió',
    ];

    public const PAGOS = [
        'P' => 'Pendiente',
        'S' => 'Pagado',
        'D' => 'Devuelto',
    ];

    public function estadoTexto(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function pagoTexto(): string
    {
        return self::PAGOS[$this->estado_pago] ?? $this->estado_pago;
    }

    /* =========================================================
       ALGORITMO ANTI-SOLAPAMIENTO
       ========================================================= */
    public static function haySolapamiento(
        int    $idbarbero,
        string $fecha,
        string $horaInicio,
        string $horaFin,
        ?int   $idcitaExcluir = null
    ): bool {
        $query = self::where('idbarbero', $idbarbero)
            ->where('fecha', $fecha)
            ->whereIn('estado', ['P', 'C', 'E'])
            ->where('hora_inicio', '<', $horaFin)
            ->where('hora_fin',    '>', $horaInicio);

        if ($idcitaExcluir) {
            $query->where('idcita', '!=', $idcitaExcluir);
        }

        return $query->exists();
    }

    public static function duracionConMargen(int $duracionServicio, int $margen = 10): int
    {
        return $duracionServicio + $margen;
    }
}