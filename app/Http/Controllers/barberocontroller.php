<?php

namespace App\Http\Controllers;

use App\Models\barbero;
use App\Models\servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class barberocontroller
{
    // ---------- Vista separada: servicios para cambiar foto ----------
    public function servicios()
    {
        $servicios = servicio::orderBy('idservicio')->get();

        return view('barbero.servicios', compact('servicios'));
    }

    // ---------- Mi perfil: editar si existe, crear si no ----------
    public function perfil()
    {
        $barbero = $this->perfilDelUsuario();

        return view('barbero.perfil', compact('barbero'));
    }

    // ---------- Guardar perfil + foto con integridad ----------
    public function actualizarPerfil(Request $request)
    {
        $barbero = $this->perfilDelUsuario();
        $user    = $request->user();

        $request->validate([
            'nombre'   => 'required|string|max:80',
            'apellido' => 'required|string|max:80',
            'telefono' => 'required|string|max:45',
            'perfil'   => 'nullable|string|max:120',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto.image' => 'El archivo debe ser una imagen.',
            'foto.mimes' => 'Formatos permitidos: jpg, png o webp.',
            'foto.max'   => 'La foto no debe pasar de 2 MB.',
        ]);

        // 1) Se sube la foto nueva SIN borrar la anterior todavía
        $fotoAnterior = $barbero->foto;
        $nuevaFoto    = $request->hasFile('foto') ? $this->moverFoto($request) : null;

        // 2) Los cambios en BD viajan en transacción: todo o nada
        DB::transaction(function () use ($request, $barbero, $user, $nuevaFoto) {
            $barbero->nombre   = $request->input('nombre');
            $barbero->apellido = $request->input('apellido');
            $barbero->telefono = $request->input('telefono');
            $barbero->perfil   = $request->input('perfil');

            if ($nuevaFoto) {
                $barbero->foto = $nuevaFoto;
            }

            $barbero->save();

            // Sincroniza la cuenta (el nombre sale en los correos OTP)
            $user->nombre   = $barbero->nombre;
            $user->apellido = $barbero->apellido;
            $user->telefono = $barbero->telefono;
            $user->save();
        });

        // 3) Recién confirmada la transacción, se borra la foto vieja del disco
        if (
            $nuevaFoto && $fotoAnterior && $fotoAnterior !== $nuevaFoto
            && file_exists(public_path($fotoAnterior))
        ) {
            unlink(public_path($fotoAnterior));
        }

        return redirect()->route('barbero.perfil')->with('status', 'Perfil guardado correctamente.');
    }

    // ---------- Un solo perfil por usuario: edita o crea, nunca duplica ----------
    private function perfilDelUsuario(): barbero
    {
        $user    = auth()->user();
        $barbero = barbero::where('idusuario', $user->getKey())->first();

        if ($barbero) {
            return $barbero;              // ya existe → modo edición
        }

        // no existe → se crea UNA sola vez, vinculado a la cuenta
        $barbero = new barbero();
        $barbero->idbarbero = (barbero::max('idbarbero') ?? 0) + 1;  // sin autoincremental
        $barbero->idusuario = $user->getKey();
        $barbero->nombre    = $user->nombre;
        $barbero->apellido  = $user->apellido;
        $barbero->telefono  = $user->telefono;
        $barbero->perfil    = null;
        $barbero->activo    = 1;
        $barbero->save();

        return $barbero;
    }

    // ---------- Solo mueve el archivo nuevo (no toca el viejo) ----------
    // ---------- Mueve la foto y EXIGE que quede en disco ----------
    private function moverFoto(Request $request): string
    {
        $carpeta = public_path('images/barberos');

        if (! is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $archivo = $request->file('foto');
        $nombre  = 'barbero-' . $request->user()->getKey() . '-' . time() . '.' . $archivo->getClientOriginalExtension();

        $archivo->move($carpeta, $nombre);

        // Si no quedó escrito, no guardamos ruta fantasma: error visible
        if (! file_exists($carpeta . DIRECTORY_SEPARATOR . $nombre)) {
            abort(500, 'La foto no llegó al disco. Revisa permisos de: ' . $carpeta);
        }

        return 'images/barberos/' . $nombre;
    }
}
