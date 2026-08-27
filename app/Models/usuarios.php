<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\Mail;

class usuarios extends Authenticatable
{
    use Notifiable;
    protected $table = 'users';

    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'email',
        'password',
        'rol',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function sendPasswordResetNotification($token)
{
    // Enlace absoluto construido con APP_URL (nunca sale roto)
    $url = rtrim(config('app.url'), '/')
         . '/reset-password/' . $token
         . '?email=' . urlencode($this->email);

    Mail::to($this->email)->send(new ResetPasswordMail($url, $this->nombre));
}
}