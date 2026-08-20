<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;    



use App\Models\usuarios;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class logincontroller
{
    public function Register(Request $request)
    {
        $users = new usuarios();
        $users->nombre = $request->input('nombre');
        $users->apellido = $request->input('apellido');
        $users->telefono = $request->input('telefono');
        $users->email = $request->input('email');   
        $users->password = Hash::make($request->input('password'));

        $users -> save();

        auth::login($users);

        return redirect()->route('hclient');
    }
    public function Login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $remember = ($request->has('remember') ? true : false);
        if (Auth::attempt($credentials,$remember)) {
            $user = Auth::user();
            if ($user->rol === 'admin') {
                return Redirect()-> intended();
                return redirect()->route('hadmin');
            } elseif ($user->rol === 'barbero') {
                return Redirect()-> intended();
                return redirect()->route('hbarbero');
            } else {
                return Redirect()-> intended();
                return redirect()->route('hclient');
            }
        } else {
            return redirect()->back()->withErrors(['email' => 'Credenciales inválidas']);
        }
    }

    public function Logout(Request $request)
    {
        Auth::logout();
 
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('index');
    }
}
