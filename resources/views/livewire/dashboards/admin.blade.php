<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administrador | BARBERLINK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @include('partials.barber-style')
</head>
<body class="barber-theme barber-page">

    <div class="barber-stripe"></div>

    @php
        $user = auth()->user();
        $nombreCompleto = ucwords(strtolower(trim($user->nombre . ' ' . ($user->apellido ?? ''))));
        $totalClientes = \DB::table('users')->where('rol', 'cliente')->count();
        $totalBarberos = \DB::table('users')->where('rol', 'barbero')->count();
        $totalServicios = \DB::table('servicio')->count();
        $totalCitas = \DB::table('cita')->count();
        $ingresos = \DB::table('factura')->sum('total') ?? 0;
        $ultimosUsuarios = \DB::table('users')->orderByDesc('created_at')->limit(5)->get();
    @endphp

    <nav class="navbar px-3 px-lg-4 py-3">
        <div class="container-xxl">
            <a class="navbar-brand text-light" href="{{ url('/') }}">
                <i class="bi bi-scissors text-gold me-2"></i>Barber<span>Link</span>
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-lg-inline text-secondary small">
                    <i class="bi bi-shield-lock text-gold me-1"></i>{{ $nombreCompleto }}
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
            <p class="hero-badge text-uppercase mb-2">Panel de administrador</p>
            <h1 class="h2 fw-bold">
                Bienvenido, <span class="text-gold">{{ $nombreCompleto }}</span>
            </h1>
            <p class="text-secondary mb-0">Control total de la barbería.</p>
        </div>

        {{-- Estadísticas: se reparten solas según el tamaño --}}
        <div class="row g-4 mb-5">
            <div class="col-6 col-md-4 col-xxl">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">{{ $totalClientes }}</div>
                    <small class="text-secondary">Clientes</small>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xxl">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">{{ $totalBarberos }}</div>
                    <small class="text-secondary">Barberos</small>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xxl">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">{{ $totalServicios }}</div>
                    <small class="text-secondary">Servicios</small>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xxl">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">{{ $totalCitas }}</div>
                    <small class="text-secondary">Citas</small>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xxl">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">${{ number_format($ingresos, 0, ',', '.') }}</div>
                    <small class="text-secondary">Ingresos</small>
                </div>
            </div>
        </div>

        {{-- Opciones --}}
        <div class="row g-4">
            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-people"></i></div>
                    <h5 class="text-light">Usuarios</h5>
                    <p class="small text-secondary mb-0">Clientes y barberos.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-scissors"></i></div>
                    <h5 class="text-light">Servicios</h5>
                    <p class="small text-secondary mb-0">Precios y catálogo.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-calendar2-week"></i></div>
                    <h5 class="text-light">Citas</h5>
                    <p class="small text-secondary mb-0">Control de todas las citas.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-receipt-cutoff"></i></div>
                    <h5 class="text-light">Facturas</h5>
                    <p class="small text-secondary mb-0">Pagos y métodos.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-graph-up-arrow"></i></div>
                    <h5 class="text-light">Reportes</h5>
                    <p class="small text-secondary mb-0">Ingresos y desempeño.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-gear"></i></div>
                    <h5 class="text-light">Configuración</h5>
                    <p class="small text-secondary mb-0">Horarios del negocio.</p>
                </div>
            </div>
        </div>

        {{-- Tabla responsive de Bootstrap --}}
        <div class="card-barber p-4 mt-5">
            <h5 class="text-gold mb-4"><i class="bi bi-person-plus me-2"></i>Últimos usuarios registrados</h5>

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle small mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Rol</th>
                            <th>Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ultimosUsuarios as $u)
                            <tr>
                                <td>{{ trim($u->nombre . ' ' . ($u->apellido ?? '')) }}</td>
                                <td><span class="badge text-bg-warning">{{ $u->rol }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($u->created_at)->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-secondary">Sin usuarios registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <footer class="footer-barber py-4 text-center text-secondary small">
        <div class="container-xxl">© {{ date('Y') }} BARBERLINK</div>
    </footer>
</body>
</html>