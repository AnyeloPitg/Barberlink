<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agenda extends Model
{
    protected $table = 'agenda';
    protected $primaryKey = 'idagenda';
    public $timestamps = false; // La tabla no tiene created_at/updated_at

    protected $fillable = [
        'fecha',
        'horainicio',
        'horafin',
        'idbarbero',
    ];

    protected $casts = [
        'fecha'      => 'date',
        'horainicio' => 'datetime:H:i',
        'horafin'    => 'datetime:H:i',
    ];

    /* =========================================================
       RELACIONES
       ========================================================= */
    public function barbero(): BelongsTo
    {
        return $this->belongsTo(Barbero::class, 'idbarbero');
    }

    /* =========================================================
       SCOPES
       ========================================================= */
    public function scopeDelBarbero($query, int $idbarbero)
    {
        return $query->where('idbarbero', $idbarbero);
    }

    public function scopeDelDia($query, string $fecha)
    {
        return $query->where('fecha', $fecha);
    }

    public function scopeFuturas($query)
    {
        return $query->where('fecha', '>=', today());
    }

    /* =========================================================
       HELPERS
       ========================================================= */
    public function duracionEnMinutos(): int
    {
        $inicio = \Carbon\Carbon::parse($this->horainicio);
        $fin    = \Carbon\Carbon::parse($this->horafin);
        return $inicio->diffInMinutes($fin);
    }

    /**
     * ¿El barbero trabaja ese día?
     */
    public static function trabajaElDia(int $idbarbero, string $fecha): bool
    {
        return self::where('idbarbero', $idbarbero)
            ->where('fecha', $fecha)
            ->exists();
    }

    /**
     * Obtiene el horario del barbero para un día específico.
     * Devuelve null si no trabaja ese día.
     */
    public static function horarioDelDia(int $idbarbero, string $fecha): ?self
    {
        return self::where('idbarbero', $idbarbero)
            ->where('fecha', $fecha)
            ->first();
    }

}