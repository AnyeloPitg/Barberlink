<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de cliente | BARBERLINK</title>

    {{-- Bootstrap: estructura y responsive --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Paleta de colores de BARBERLINK --}}
    @include('partials.barber-style')
</head>
<body class="barber-theme barber-page">

    <div class="barber-stripe"></div>

    {{-- Variables locales: nunca salen "undefined" --}}
    @php
        $user = auth()->user();
        $nombreCompleto = ucwords(strtolower(trim($user->nombre . ' ' . ($user->apellido ?? ''))));
        $totalCitas = \DB::table('cita')->where('idcliente', $user->id)->count();
        $totalServicios = \DB::table('servicio')->count();
    @endphp

    {{-- Navbar --}}
    <nav class="navbar px-3 px-lg-4 py-3">
        <div class="container-xxl">
            <a class="navbar-brand text-light" href="{{ url('/') }}">
                <i class="bi bi-scissors text-gold me-2"></i>Barber<span>Link</span>
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-lg-inline text-secondary small">
                    <i class="bi bi-person-circle text-gold me-1"></i>{{ $nombreCompleto }}
                </span>

                {{-- Tu cierre de sesión, sin cambios --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-gold btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- container-xxl: aprovecha monitores grandes --}}
    <main class="flex-grow-1 container-xxl py-5">

        {{-- Bienvenida --}}
        <div class="mb-5">
            <p class="hero-badge text-uppercase mb-2">Panel de cliente</p>
            <h1 class="h2 fw-bold">
                ¡Bienvenido, <span class="text-gold">{{ $nombreCompleto }}</span>!
            </h1>
            <p class="text-secondary mb-0">¿Qué deseas hacer hoy en tu barbería?</p>
        </div>

        {{-- Estadísticas: 2 por fila en celular, 3 en PC --}}
        <div class="row g-4 mb-5">
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">{{ $totalCitas }}</div>
                    <small class="text-secondary">Mis citas</small>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">{{ $totalServicios }}</div>
                    <small class="text-secondary">Servicios</small>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 text-center">
                    <div class="h3 fw-bold text-gold mb-0">{{ ucfirst($user->rol ?? 'cliente') }}</div>
                    <small class="text-secondary">Mi rol</small>
                </div>
            </div>
        </div>

        {{-- Opciones: 1 en celular, 2 en tablet, 3 en PC, 4 en pantallas gigantes --}}
        <div class="row g-4">
            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-calendar2-plus"></i></div>
                    <h5 class="text-light">Agendar cita</h5>
                    <p class="small text-secondary mb-0">Elige servicio, barbero y hora.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-clock-history"></i></div>
                    <h5 class="text-light">Mis citas</h5>
                    <p class="small text-secondary mb-0">Consulta o reprograma.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <a href="{{ url('/') }}" class="text-decoration-none">
                    <div class="card-barber p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-scissors"></i></div>
                        <h5 class="text-light">Servicios</h5>
                        <p class="small text-secondary mb-0">Catálogo y precios.</p>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-receipt"></i></div>
                    <h5 class="text-light">Mis facturas</h5>
                    <p class="small text-secondary mb-0">Pagos y comprobantes.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-star"></i></div>
                    <h5 class="text-light">Barbero favorito</h5>
                    <p class="small text-secondary mb-0">Guarda tu barbero de confianza.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-barber p-4">
                    <span class="badge text-bg-warning float-end">Próximamente</span>
                    <div class="feature-icon mb-3"><i class="bi bi-person-gear"></i></div>
                    <h5 class="text-light">Mi perfil</h5>
                    <p class="small text-secondary mb-0">Actualiza tus datos.</p>
                </div>
            </div>
        </div>

        {{-- Mis datos --}}
        <div class="card-barber p-4 mt-5">
            <h5 class="text-gold mb-4"><i class="bi bi-person-vcard me-2"></i>Mis datos</h5>

            <div class="row g-4 small">
                <div class="col-6 col-md-3">
                    <span class="text-secondary d-block mb-1">Nombre</span>
                    <span class="fw-semibold">{{ $user->nombre ? ucwords(strtolower($user->nombre)) : '—' }}</span>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-secondary d-block mb-1">Apellido</span>
                        <span class="fw-semibold">{{ $user->apellido ? ucwords(strtolower($user->apellido)) : '—' }}</span>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-secondary d-block mb-1">Teléfono</span>
                    <span class="fw-semibold">{{ $user->telefono ?? '—' }}</span>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-secondary d-block mb-1">Correo</span>
                    <span class="fw-semibold">{{ $user->email }}</span>
                </div>
            </div>
        </div>

    </main>

    <footer class="footer-barber py-4 text-center text-secondary small">
        <div class="container-xxl">© {{ date('Y') }} BARBERLINK</div>
    </footer>
</body>
</html>