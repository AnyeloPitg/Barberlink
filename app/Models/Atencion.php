<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Atencion extends Model
{
    protected $table = 'atencion';
    protected $primaryKey = 'idatencion';
    public $timestamps = false; // La tabla no tiene created_at/updated_at

    protected $fillable = [
        'precio',
        'duracion',
        'idcita',
        'idservicio',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
    ];

    /* =========================================================
       RELACIONES
       ========================================================= */
    public function cita(): BelongsTo
    {
        return $this->belongsTo(Cita::class, 'idcita');
    }

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class, 'idservicio');
    }

    /* =========================================================
       SCOPES
       ========================================================= */
    public function scopeDeLaCita($query, int $idcita)
    {
        return $query->where('idcita', $idcita);
    }
}