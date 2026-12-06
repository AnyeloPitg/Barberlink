<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class servicio extends Model
{
    // Nombre real de tu tabla (singular)
    protected $table = 'servicio';

    // Nombre real de tu clave primaria
    protected $primaryKey = 'idservicio';

    // Tu tabla no tiene created_at / updated_at
    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion', 'precio', 'duracion', 'activo'];

    public function atenciones(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Atencion::class, 'idservicio');
}
}