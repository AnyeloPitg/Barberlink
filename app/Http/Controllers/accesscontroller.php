<?php

namespace App\Http\Controllers;

use App\Mail\CodigoAccesoMail;
use App\Models\usuarios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class accesscontroller
{
    // ---------- 1) Enviar el código al correo ----------
    public function sendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'No encontramos una cuenta con ese correo.',
        ]);

        $user = usuarios::where('email', strtolower(trim($request->email)))->first();

        $codigo = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->codigo_acceso = Hash::make($codigo);
        $user->codigo_expira = now()->addMinutes(10);
        $user->save();

        Mail::to($user->email)->send(new CodigoAccesoMail($codigo, $user->nombre));

        return redirect()
            ->route('login.verify', ['email' => $user->email])
            ->with('status', 'Te enviamos un código de 6 dígitos por correo.');
    }

    // ---------- 2) Verificar el código e iniciar sesión ----------
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email'  => 'required|email',
            'codigo' => 'required|string|size:6',
        ]);

        $user = usuarios::where('email', strtolower(trim($request->email)))->first();

        if (! $user || ! $user->codigo_acceso) {
            return back()->withErrors(['codigo' => 'Primero solicita un código.']);
        }

        if ($user->codigo_expira->isPast()) {
            return back()->withErrors(['codigo' => 'El código expiró. Solicita uno nuevo.']);
        }

        if (! Hash::check($request->codigo, $user->codigo_acceso)) {
            return back()->withErrors(['codigo' => 'Código incorrecto.']);
        }

        // Un solo uso
        $user->codigo_acceso = null;
        $user->codigo_expira = null;
        $user->save();

        Auth::login($user);

        // Redirección por rol (R004)
        if ($user->rol === 'administrador') {
            return redirect()->route('hadmin');
        }

        if ($user->rol === 'barbero') {
            return redirect()->route('hbarbero');
        }

        return redirect()->route('hclient');
    }
}