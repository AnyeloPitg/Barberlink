<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barbero extends Model
{
    protected $table = 'barbero';
    protected $primaryKey = 'idbarbero';
    public $timestamps = false;
    protected $fillable = ['idusuario', 'nombre', 'apellido', 'telefono', 'perfil', 'activo', 'foto'];

    public function agenda(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Agenda::class, 'idbarbero');
}

public function citas(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Cita::class, 'idbarbero');
}
}