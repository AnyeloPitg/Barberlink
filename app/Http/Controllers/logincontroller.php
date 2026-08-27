<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\usuarios;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class logincontroller 
{
    public function Login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // UN solo return por rol (aquí estaba el error del código muerto)
            if ($user->rol === 'administrador') {
                return redirect()->route('hadmin');
            }

            if ($user->rol === 'barbero') {
                return redirect()->route('hbarbero');
            }

            return redirect()->route('hclient');
        }

        return redirect()->back()->withErrors(['email' => 'Credenciales inválidas']);
    }

}