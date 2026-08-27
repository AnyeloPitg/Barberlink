<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    /**
     * Cerrar sesión desde Livewire
     */
    public function logout()
    {
        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();

        return $this->redirect('/', navigate: false);
    }

    public function render()
    {
        $user = Auth::user();
        $nombreCompleto = trim($user->name . ' ' . $user->apellido);

        // ---------- Datos cliente ----------
        $totalCitas = DB::table('cita')->where('idcliente', $user->id)->count();
        $citasPendientes = DB::table('cita')->where('idcliente', $user->id)->where('estado', 'P')->count();
        $totalServicios = DB::table('servicio')->count();

        // ---------- Datos barbero ----------
        $barbero = DB::table('barbero')->where('idusuario', $user->id)->first();

        $citasHoy = 0;
        $citasCompletadas = 0;
        $balance = 0;

        if ($barbero) {
            $citasHoy = DB::table('cita')
                ->where('idbarbero', $barbero->idbarbero)
                ->whereDate('fecha', now()->toDateString())
                ->count();

            $citasCompletadas = DB::table('cita')
                ->where('idbarbero', $barbero->idbarbero)
                ->where('estado', 'C')
                ->count();

            $balance = DB::table('cita')
                ->join('factura', 'cita.idfactura', '=', 'factura.idfactura')
                ->where('cita.idbarbero', $barbero->idbarbero)
                ->sum('factura.total');
        }

        // ---------- Datos administrador ----------
        $totalClientes = DB::table('users')->where('rol', 'cliente')->count();
        $totalBarberos = DB::table('users')->where('rol', 'barbero')->count();
        $totalCitasGlobal = DB::table('cita')->count();
        $ingresos = DB::table('factura')->sum('total') ?? 0;

        $ultimosUsuarios = DB::table('users')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get(['name', 'apellido', 'rol', 'created_at']);

        $data = compact(
            'user', 'nombreCompleto',
            'totalCitas', 'citasPendientes', 'totalServicios',
            'barbero', 'citasHoy', 'citasCompletadas', 'balance',
            'totalClientes', 'totalBarberos', 'totalCitasGlobal', 'ingresos',
            'ultimosUsuarios'
        );
    }
}