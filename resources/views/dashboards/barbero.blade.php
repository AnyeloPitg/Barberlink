<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de barbero | BARBERLINK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @include('partials.barber-style')
</head>

<body class="barber-theme barber-page d-flex flex-column min-vh-100">

    <div class="barber-stripe"></div>

    @php
        $user = auth()->user();
        $nombreCompleto = ucwords(strtolower(trim($user->nombre . ' ' . ($user->apellido ?? ''))));

        $barbero = \App\Models\barbero::where('idusuario', $user->getKey())->first();

        $citasHoy = $barbero
            ? \DB::table('cita')
                ->where('idbarbero', $barbero->idbarbero)
                ->whereDate('fecha', now()->toDateString())
                ->count()
            : 0;

        $citasCompletadas = $barbero
            ? \DB::table('cita')->where('idbarbero', $barbero->idbarbero)->where('estado', 'C')->count()
            : 0;

        $balance = $barbero
            ? \DB::table('cita')
                ->join('factura', 'cita.idfactura', '=', 'factura.idfactura')
                ->where('cita.idbarbero', $barbero->idbarbero)
                ->sum('factura.total')
            : 0;
    @endphp

    <nav class="navbar px-3 px-lg-4 py-3">
        <div class="container-fluid px-4 px-lg-5">
            <a class="navbar-brand text-light" href="{{ url('/') }}">
                <i class="bi bi-scissors text-gold me-2"></i>Barber<span>Link</span>
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-lg-inline text-secondary small">
                    <i class="bi bi-scissors text-gold me-1"></i>{{ $nombreCompleto }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-gold btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>


   <main class="flex-grow-1 container-fluid px-4 px-lg-5 py-4">

        {{-- ---------- Encabezado ---------- --}}
        <div class="mb-4">
            <p class="hero-badge text-uppercase mb-2">Panel de barbero</p>
            <h1 class="h2 fw-bold">
                ¡Bienvenido, <span class="text-gold">{{ $nombreCompleto }}</span>!
            </h1>
            <p class="text-secondary mb-0">
                {{ $barbero->perfil ?? 'Tu perfil profesional aún no está registrado.' }}
            </p>
        </div>

        {{-- ---------- Estadísticas ---------- --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 text-center">
                    <div class="h2 fw-bold text-gold mb-0">{{ $citasHoy }}</div>
                    <small class="text-secondary">Citas hoy</small>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 text-center">
                    <div class="h2 fw-bold text-gold mb-0">{{ $citasCompletadas }}</div>
                    <small class="text-secondary">Completadas</small>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 text-center">
                    <div class="h2 fw-bold text-gold mb-0">${{ number_format($balance, 0, ',', '.') }}</div>
                    <small class="text-secondary">Balance</small>
                </div>
            </div>
        </div>

        {{-- ---------- Puertas ---------- --}}
        <div class="row g-3">

            <div class="col-6 col-md-4">
                <a href="{{ route('barbero.servicios') }}" class="text-decoration-none text-reset d-block h-100">
                    <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
                        <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Gestionar</span>
                        <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;"><i class="bi bi-scissors"></i></div>
                        <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Servicios</h3>
                        <p class="text-secondary mb-0" style="font-size:.8rem;">Sube y cambia las fotos de los cortes.</p>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4">
                <a href="{{ route('barbero.perfil') }}" class="text-decoration-none text-reset d-block h-100">
                    <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
                        <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">{{ $barbero ? 'Editar' : 'Crear' }}</span>
                        <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;"><i class="bi bi-person-gear"></i></div>
                        <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Mi perfil</h3>
                        <p class="text-secondary mb-0" style="font-size:.8rem;">{{ $barbero ? 'Edita tus datos y tu foto.' : 'Crea tu perfil profesional.' }}</p>
                    </div>
                </a>
            </div>

           <div class="col-6 col-md-4">
    <a href="{{ route('barbero.agenda') }}" class="text-decoration-none text-reset d-block h-100">
        <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
            <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Gestionar</span>
            <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;">
                <i class="bi bi-calendar-week"></i>
            </div>
            <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Mi agenda</h3>
            <p class="text-secondary mb-0" style="font-size:.8rem;">Define tu horario semanal.</p>
        </div>
    </a>
</div>

            <div class="col-6 col-md-4">
                <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
                    <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Próximamente</span>
                    <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;"><i class="bi bi-clock-history"></i></div>
                    <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Citas de hoy</h3>
                    <p class="text-secondary mb-0" style="font-size:.8rem;">Atiende y confirma citas.</p>
                </div>
            </div>

            <div class="col-6 col-md-4">
                <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
                    <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Próximamente</span>
                    <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;"><i class="bi bi-cash-stack"></i></div>
                    <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Mi balance</h3>
                    <p class="text-secondary mb-0" style="font-size:.8rem;">Finanzas por mes.</p>
                </div>
            </div>

            <div class="col-6 col-md-4">
                <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
                    <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Próximamente</span>
                    <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;"><i class="bi bi-people"></i></div>
                    <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Mis clientes</h3>
                    <p class="text-secondary mb-0" style="font-size:.8rem;">Historial de atendidos.</p>
                </div>
            </div>

        </div>

    </main>

    <footer class="footer-barber py-4 text-center text-secondary small">
        <div class="container-fluid px-4 px-lg-5">© {{ date('Y') }} BARBERLINK</div>
    </footer>
</body>

</html>