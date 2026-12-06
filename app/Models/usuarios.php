<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class usuarios extends Authenticatable
{

    protected $primaryKey = 'id';

    public $incrementing = false;
    
    protected $table = 'users';

    protected $fillable = ['nombre', 'apellido', 'telefono', 'email', 'rol'];

    protected $hidden = ['remember_token'];

    protected $casts = [
        'codigo_expira' => 'datetime',
    ];

  public function barbero(): \Illuminate\Database\Eloquent\Relations\HasOne
{
    return $this->hasOne(Barbero::class, 'idusuario');
}

public function citas(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Cita::class, 'idcliente');
}
}
