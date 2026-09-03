<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\usuarios;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class registercontroller
{
    public function Register(Request $request)
    {
        // ---------- VALIDACIÓN  ----------
        $request->validate([
            'nombre'   => 'required|string|max:15',
            'apellido' => 'required|string|max:15',
            'telefono' => 'required|string|max:45',
            'email'    => 'required|email|unique:users,email|max:255',
            'password' => 'required|min:8|confirmed',
        ], [
            'nombre.required'    => 'El nombre es obligatorio.',
            'nombre.max'         => 'El nombre no puede pasar de 15 caracteres.',
            'apellido.required'  => 'El apellido es obligatorio.',
            'apellido.max'       => 'El apellido no puede pasar de 15 caracteres.',
            'telefono.required'  => 'El teléfono es obligatorio.',
            'email.required'     => 'El correo es obligatorio.',
            'email.email'        => 'Escribe un correo válido.',
            'email.unique'       => 'Este correo ya está registrado. Intenta iniciar sesión.',
            'password.required'  => 'La contraseña es obligatoria.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        // ---------- CREAR EL USUARIO ----------
        $users = new usuarios();
        $users->nombre   = $request->input('nombre');
        $users->apellido = $request->input('apellido');
        $users->telefono = $request->input('telefono');
        $users->email    = strtolower(trim($request->input('email')));
        $users->password = Hash::make($request->input('password'));
        $users->rol      = 'cliente';

        $users->save();

        // ---------- LOGIN AUTOMÁTICO Y REDIRECCIÓN ----------
        Auth::login($users);

        return redirect()->route('hclient');
    }
}