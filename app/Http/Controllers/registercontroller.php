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
    $request->validate([
        
        'nombre'   => 'required|string|max:15',
        'apellido' => 'required|string|max:15',
        'telefono' => 'required|string|max:45',
        'email'    => 'required|email|unique:users,email|max:255',
    ], [
        'nombre.required'   => 'El nombre es obligatorio.',
        'nombre.max'        => 'El nombre no puede pasar de 15 caracteres.',
        'apellido.required' => 'El apellido es obligatorio.',
        'apellido.max'      => 'El apellido no puede pasar de 15 caracteres.',
        'telefono.required' => 'El teléfono es obligatorio.',
        'email.required'    => 'El correo es obligatorio.',
        'email.email'       => 'Escribe un correo válido.',
        'email.unique'      => 'Este correo ya está registrado.',
    ]);

    $users = new usuarios();
    $users->id       = (usuarios::max('id') ?? 0) + 1; 
    $users->nombre   = $request->input('nombre');
    $users->apellido = $request->input('apellido');
    $users->telefono = $request->input('telefono');
    $users->email    = strtolower(trim($request->input('email')));
    $users->rol      = 'cliente';
    $users->save();

    Auth::login($users);

    return redirect()->route('hclient');
}
}