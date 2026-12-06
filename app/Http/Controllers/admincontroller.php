<?php

namespace App\Http\Controllers;

use App\Models\barbero;
use App\Models\servicio;
use App\Models\usuarios;
use Illuminate\Http\Request;

class admincontroller
{
    // ================= USUARIOS =================
    public function editarUsuario(int $id)
    {
        $usuario = usuarios::findOrFail($id);

        return view('admin.editar-usuario', compact('usuario'));
    }

    public function actualizarUsuario(Request $request, int $id)
    {
        $usuario = usuarios::findOrFail($id);

        $request->validate([
            'nombre'   => 'required|string|max:15',
            'apellido' => 'required|string|max:15',
            'telefono' => 'required|string|max:45',
            'email'    => 'required|email|max:255|unique:users,email,' . $id,
            'rol'      => 'required|in:cliente,barbero,administrador',
        ], [
            'email.unique' => 'Ese correo ya pertenece a otro usuario.',
            'rol.in'       => 'El rol debe ser cliente, barbero o administrador.',
        ]);

        $usuario->nombre   = $request->input('nombre');
        $usuario->apellido = $request->input('apellido');
        $usuario->telefono = $request->input('telefono');
        $usuario->email    = strtolower(trim($request->input('email')));
        $usuario->rol      = $request->input('rol');
        $usuario->save();

        return redirect()->route('admin.usuarios')->with('status', 'Usuario actualizado correctamente.');
    }

    // ================= BARBEROS =================
  /**
 * Muestra el formulario para editar un barbero.
 */
public function editarBarbero($idbarbero)
{
    $barbero = Barbero::findOrFail($idbarbero);
    
    // Obtener usuarios con rol barbero para el select de vinculación
    $usuariosBarbero = usuarios::where('rol', 'barbero')->get();
    
    return view('admin.editar-barbero', compact('barbero', 'usuariosBarbero'));
}

/**
 * Actualiza los datos de un barbero.
 */
public function actualizarBarbero(Request $request, $idbarbero)
{
    $request->validate([
        'nombre'    => 'required|string|max:20',
        'apellido'  => 'required|string|max:20',
        'telefono'  => 'required|string|max:45',
        'perfil'    => 'nullable|string|max:255',
        'activo'    => 'required|boolean',
        'idusuario' => 'nullable|exists:users,id',
    ]);

    $barbero = Barbero::findOrFail($idbarbero);

    $barbero->update([
        'nombre'    => $request->nombre,
        'apellido'  => $request->apellido,
        'telefono'  => $request->telefono,
        'perfil'    => $request->perfil,
        'activo'    => $request->activo,
        'idusuario' => $request->idusuario,
    ]);

    // Sincronizar nombre y apellido en la tabla users si está vinculado
    if ($barbero->idusuario) {
        usuarios::where('id', $barbero->idusuario)->update([
            'nombre'   => $request->nombre,
            'apellido' => $request->apellido,
            'telefono' => $request->telefono,
        ]);
    }

    return redirect()->route('admin.usuarios')
        ->with('status', 'Barbero actualizado correctamente.');
}

    // ================= SERVICIOS =================
    public function editarServicio(int $id)
    {
        $servicio = servicio::findOrFail($id);

        return view('admin.editar-servicio', compact('servicio'));
    }

  public function actualizarServicio(Request $request, int $id)
{
    $servicio = servicio::findOrFail($id);

    // ---------- Usuario seguro: si no hay sesión, no explota ----------
    $user = $request->user();

    if (! $user) {
        return redirect()->route('login');
    }

    $esBarbero = $user->rol === 'barbero';

    // ---------- Reglas según el rol ----------
    $reglas = [
        'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ];

    if (! $esBarbero) {
        $reglas['nombre']      = 'required|string|max:100';
        $reglas['descripcion'] = 'nullable|string|max:255';
        $reglas['precio']      = 'required|numeric|min:0';
        $reglas['duracion']    = 'required|integer|min:5';
        $reglas['activo']      = 'required|in:0,1';
    }

    $request->validate($reglas, [
        'imagen.image' => 'El archivo debe ser una imagen.',
        'imagen.mimes' => 'Formatos permitidos: jpg, png o webp.',
        'imagen.max'   => 'La imagen no debe pasar de 2 MB.',
    ]);

    // ---------- El BARBERO solo cambia la foto ----------
    if ($esBarbero) {
        if ($request->hasFile('imagen')) {
            $servicio->imagen = $this->guardarImagen($request, $id, $servicio->imagen);
        }

        $servicio->save();

       return redirect()->route('admin.servicios')->with('status', 'Servicio actualizado correctamente.');
    }

    // ---------- El ADMIN edita todo ----------
    $servicio->nombre      = $request->input('nombre');
    $servicio->descripcion = $request->input('descripcion');
    $servicio->precio      = $request->input('precio');
    $servicio->duracion    = $request->input('duracion');
    $servicio->activo      = $request->input('activo');

    if ($request->hasFile('imagen')) {
        $servicio->imagen = $this->guardarImagen($request, $id, $servicio->imagen);
    }

    $servicio->save();

    return redirect()->route('hadmin')->with('status', 'Servicio actualizado correctamente.');
}

    // ---------- Guardar la imagen en public/images/servicios ----------
    private function guardarImagen(Request $request, int $id, ?string $imagenAnterior): string
    {
        // Borra la foto anterior para no acumular basura
        if ($imagenAnterior && file_exists(public_path($imagenAnterior))) {
            unlink(public_path($imagenAnterior));
        }

        $archivo = $request->file('imagen');
        $nombre  = 'servicio-' . $id . '-' . time() . '.' . $archivo->getClientOriginalExtension();
        $archivo->move(public_path('images/servicios'), $nombre);

        return 'images/servicios/' . $nombre;
    }

// ---------- Listados paginados ----------
public function listarUsuarios()
{
    // Dos tablas en la misma vista → cada una con SU propio parámetro de página
    $usuarios = usuarios::orderBy('id')->paginate(6, ['*'], 'usuarios_page');
    $barberos = barbero::orderBy('idbarbero')->paginate(6, ['*'], 'barberos_page');

    return view('admin.usuarios', compact('usuarios', 'barberos'));
}

public function listarServicios()
{
    $servicios = servicio::orderBy('idservicio')->paginate(8);

    return view('admin.servicios', compact('servicios'));
}


}