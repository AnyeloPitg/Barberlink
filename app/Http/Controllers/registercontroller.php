<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\usuarios;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;


class registercontroller
{
    public function Register(Request $request)
    {
        $users = new usuarios();
        $users->nombre   = $request->input('nombre');
        $users->apellido = $request->input('apellido');
        $users->telefono = $request->input('telefono');
        $users->email = strtolower(trim($request->input('email')));
        $users->password = Hash::make($request->input('password'));
        $users->rol      = 'cliente';

        $users->save();

        Auth::login($users);

        return redirect()->route('hclient');
    }
};