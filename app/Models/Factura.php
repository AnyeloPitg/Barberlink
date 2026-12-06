<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Factura extends Model
{
    protected $table = 'factura';
    protected $primaryKey = 'idfactura';
    public $timestamps = true;

    protected $fillable = [
        'idcita', 'subtotal', 'iva', 'total',
        'metodo_pago', 'estado', 'fecha_pago', 'notas',
    ];

    protected $casts = [
        'fecha_pago' => 'datetime',
        'subtotal'   => 'decimal:2',
        'iva'        => 'decimal:2',
        'total'      => 'decimal:2',
    ];

    public function cita(): BelongsTo
    {
        return $this->belongsTo(Cita::class, 'idcita');
    }

    public const ESTADOS = [
        'P' => 'Pendiente',
        'S' => 'Pagada',
        'C' => 'Cancelada',
    ];

    public const METODOS = [
        'efectivo'     => 'Efectivo',
        'tarjeta'      => 'Tarjeta',
        'transferencia'=> 'Transferencia',
        'nequi'        => 'Nequi',
        'daviplata'    => 'Daviplata',
    ];

    public function estadoTexto(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function metodoTexto(): string
    {
        return self::METODOS[$this->metodo_pago] ?? ($this->metodo_pago ?? '—');
    }

    /**
     * Genera la factura automáticamente al terminar una cita.
     */
 /**
 * Genera la factura automáticamente al terminar una cita.
 * Ahora recibe el precio total calculado desde las atenciones.
 */
public static function generarDesdeCita(Cita $cita, float $precioTotal = 0): self
{
    // Si no se pasa precio, usa el del servicio (fallback para citas antiguas)
    if ($precioTotal <= 0 && $cita->servicio) {
        $precioTotal = $cita->servicio->precio ?? 0;
    }

    $iva   = 0; // barbería exenta en Colombia (servicio personal)
    $total = $precioTotal + $iva;

    return self::create([
        'idcita'    => $cita->idcita,
        'subtotal'  => $precioTotal,
        'iva'       => $iva,
        'total'     => $total,
        'estado'    => 'P',
    ]);
}}