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
<body class="barber-theme barber-page">

    <div class="barber-stripe"></div>

    @php
        $user = auth()->user();
        $nombreCompleto = ucwords(strtolower(trim($user->nombre . ' ' . ($user->apellido ?? ''))));
        $barbero = \DB::table('barbero')->where('idusuario', $user->id)->first();

        $citasHoy = $barbero
            ? \DB::table('cita')->where('idbarbero', $barbero->idbarbero)->whereDate('fecha', now()->toDateString())->count()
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
        <div class="container-xxl">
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

    <main class="flex-grow-1 container-xxl py-5">

        <div class="mb-5">
            <p class="hero-badge text-uppercase mb-2">Panel de barbero</p>
            <h1 class="h2 fw-bold">
                ¡Bienvenido, <span class="text-gold">{{ $nombreCompleto }}</span>!
            </h1>
            <p class="text-secondary mb-0">
                {{ $barbero->perfil ?? 'Tu perfil profesional aún no está registrado.' }}
            </p>
        </div>

        {{-- Estadísticas: 2 por fila en celular, 4 en PC --}}
        <div class="row g-4 mb-5">
            <div class="col-6 col-xl-3">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">{{ $citasHoy }}</div>
                    <small class="text-secondary">Citas hoy</small>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">{{ $citasCompletadas }}</div>
                    <small class="text-secondary">Completadas</small>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">${{ number_format($balance, 0, ',', '.') }}</div>
                    <small class="text-secondary">Balance</small>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">{{ \DB::table('servicio')->count() }}</div>
                    <small class="text-secondary">Servicios</small>
                </div>
            </div>
        </div>

        {{-- Opciones --}}
        <div class="row g-4">
            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-calendar-week"></i></div>
                    <h5 class="text-light">Mi agenda</h5>
                    <p class="small text-secondary mb-0">Disponibilidad y bloqueos.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-clock-history"></i></div>
                    <h5 class="text-light">Citas de hoy</h5>
                    <p class="small text-secondary mb-0">Atiende y confirma citas.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-cash-stack"></i></div>
                    <h5 class="text-light">Mi balance</h5>
                    <p class="small text-secondary mb-0">Finanzas por mes.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-people"></i></div>
                    <h5 class="text-light">Mis clientes</h5>
                    <p class="small text-secondary mb-0">Historial de atendidos.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <a href="{{ url('/') }}" class="text-decoration-none">
                    <div class="card-barber p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-scissors"></i></div>
                        <h5 class="text-light">Servicios</h5>
                        <p class="small text-secondary mb-0">Catálogo de la barbería.</p>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-person-gear"></i></div>
                    <h5 class="text-light">Mi perfil</h5>
                    <p class="small text-secondary mb-0">Perfil profesional.</p>
                </div>
            </div>
        </div>

    </main>

    <footer class="footer-barber py-4 text-center text-secondary small">
        <div class="container-xxl">© {{ date('Y') }} BARBERLINK</div>
    </footer>
</body>
</html>