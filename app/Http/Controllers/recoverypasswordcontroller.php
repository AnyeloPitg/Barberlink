<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\usuarios;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;


class recoverypasswordcontroller
{
 // ---------- 1) Enviar enlace de recuperación ----------
public function sendResetLink(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
    ]);

    $status = Password::sendResetLink($request->only('email'));

    return $status === Password::RESET_LINK_SENT
        ? back()->with('status', 'Te hemos enviado un enlace de recuperación por correo.')
        : back()->withErrors(['email' => 'No encontramos una cuenta con ese correo.']);
}

// ---------- 2) Mostrar formulario de nueva contraseña ----------
public function showResetForm(Request $request, string $token)
{
    return view('auth.reset-password', [
        'token' => $token,
        'email' => $request->query('email'),
    ]);
}

// ---------- 3) Restablecer la contraseña ----------
public function resetPassword(Request $request)
{
    $request->validate([
        'token'    => 'required',
        'email'    => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->password = Hash::make($password);
            $user->setRememberToken(Str::random(60));
            $user->save();
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', 'Contraseña actualizada. Ya puedes iniciar sesión.')
        : back()->withErrors(['email' => 'El enlace expiró o es inválido. Inténtalo de nuevo.']);
}
};